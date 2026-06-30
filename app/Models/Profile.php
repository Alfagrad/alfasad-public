<?php

namespace App\Models;

use App\Actions\IsServiceCanBuy;
use App\Casts\ValueObject;
use App\Enums\PriceSegmentPartner;
use App\Models\Mutators\Profile\CartMutator;
use App\Models\Mutators\Profile\ConditionsMutator;
use App\Models\Mutators\Profile\TypeMutator;
use App\Models\Sale;
use App\Models\Traits\Block;
use App\Models\Traits\Delete;
Use App\Models\ProfileRealization;
use App\Support\ValueObjects\ProfileRoleValueObject;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Collection;

/**
 * @method Builder availableForPrice(string $subscription)
 * @property-read BelongsToMany $segment_partners
 */
class Profile extends Model
{

    use Block, Delete;

    protected $guarded = [];

    protected $fillable = [
        'user_id',
        'role',
        'is_blocked',
        'name',
        'email',
        'company_name',
        'unp',
        'phone',
        'phone_mob',
        'position',
        'partner_uuid',
        'agreement_uuid',
        'direct_token',
        'direct_permission',
        'status',
        'is_checked',
        'deleted',
    ];

    protected $casts = [
        'phone' => 'string',
        'role' => ValueObject::class . ':' . ProfileRoleValueObject::class,
    ];

    protected $hidden = ['conditions', 'created_at', 'updated_at'];

    /*
     * Relations
     */

    public function addresses(): HasMany
    {
        return $this->hasMany('App\Models\ProfileAddress');
    }

    public function agreement(): BelongsTo
    {
        return $this->belongsTo(Agreement::class)->withDefault();
    }

    public function carts(?int $cartId = null): HasMany
    {
        $relation = $this->hasMany(Cart::class);

        if ($cartId) {
            $relation->where('id', $cartId);
        }
        return $relation;
    }

    public function cookie_consent(): HasOne
    {
        return $this->hasOne(CookieConsent::class)->suitable()->withDefault();
    }

    public function mainCart(): HasOne
    {
        return $this->hasOne(Cart::class)->whereId($this->carts->first()->id);
    }

    public function debts(): HasMany
    {
        return $this->hasMany(Debt::class, 'unp', 'unp')->orderBy('realization_date');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function partner(): HasOne
    {
        return $this->hasOne(Partner::class, 'uuid', 'partner_uuid');
    }

    public function price_settings(): HasOne
    {
        return $this->hasOne(ProfilePriceSetting::class)->withDefault();
    }

    public function repairs(): HasMany
    {
        return $this->hasMany(Repair::class);
    }

    /** Принудительная связь контактного лица с сегментом */
    public function segment_partners(): BelongsToMany
    {
        return $this->belongsToMany(SegmentPartner::class)->wherePivot('profile_id', $this->id)->withTimestamps();
    }

    public function subscribe(): HasOne
    {
        return $this->hasOne(ProfileSubscribe::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*
        Accessors & Mutators
    */
    public function agreements(): Attribute
    {
        /** Вкл/выкл сегментирования соглашений */
        $segmented = true;

        /** Билдер всех доступных соглашений */
        $agreements = Agreement::available();

        /** Ценовые сегменты клиента */
        $segments = $this->partner?->segments ?? [];

        /** Сегмент выбранный принудительно */
        $selectedSegment = $this->priceSegmentSelectedUuid();

        /** Соглашения для */
        $agreements = match (true) {
            !$segmented => $agreements->free(), // Д цена
            (bool)$selectedSegment => $agreements->segmented($selectedSegment), // сегмента выбранного принудительно
            count($segments) > 0 => $agreements->segmented($segments), // сегментов партнера
            default => $agreements->segmented([PriceSegmentPartner::C]), // По умолчанию Ц
        };

        return Attribute::make(fn(): Collection => $agreements->get());
    }

    public function email(): Attribute
    {
        return Attribute::make(fn(?string $value): string => strtolower($this->user?->email ?? ''));
    }

    public function cart(): Attribute
    {
        return Attribute::make(fn(): CartMutator => new CartMutator($this));
    }

    private function is_employee(): Attribute
    {
        return Attribute::make(fn(): bool => in_array($this->user->role_id, [1, 5, 9]));
    }

    /*
     * Methods
     */

    public function isService(): bool
    {
        return $this->type->service();
    }

    public function isDealer(): bool
    {
        return $this->type->dealer();
    }

    public function conditions(): Attribute
    {
        return Attribute::make(fn(?bool $property, array $attributes): ConditionsMutator => new ConditionsMutator($attributes));
    }

    public function type(): Attribute
    {
        return Attribute::make(fn(?bool $property, array $attributes): TypeMutator => new TypeMutator($attributes));
    }

    public function debt(): Attribute
    {
        return Attribute::make(fn(): Debt => $this->debts->first() ?? new Debt);
    }

    public function priceTypes(): Attribute
    {

        $agreement = $this->agreement;
        $priceTypesUuids = [];
        if ($agreement->exists) {
            $priceTypesUuids = [$agreement->price_type->uuid];
        }
        $priceTypesUuids[] = '27bb1c97-483d-11ec-9b82-005056a0b35f';

        return Attribute::make(fn(): array =>  $priceTypesUuids);
    }

    public function priceSegment(): Attribute
    {
        /**
         * Если выбран сегмент
         * - пытаемся получить объект
         * - если нет - возвращаемсегмент партнера
         * если нет
         * - возвращаем сегмент партнера
         */
        return Attribute::make(fn(): PriceSegmentPartner => $this->priceSegmentSelectedUuid()
            ? PriceSegmentPartner::tryFrom($this->priceSegmentSelectedUuid()) ?? PriceSegmentPartner::first([$this->partner?->price_segment->value ?? ''] ?? [])
            : PriceSegmentPartner::first([$this->partner?->price_segment->value ?? ''] ?? []));
    }

    /**
     * Ууид сегмента выбранного принудительно
     *
     * @return string|null
     */
    public function priceSegmentSelectedUuid(): ?string
    {
        return  $this->segment_partners->pluck('uuid')->first();
    }

    public function repair(): Attribute
    {
        return Attribute::make(fn(): Repair => $this->repairs->first() ?? new Repair);
    }

    public function segments(): Attribute
    {
        return Attribute::make(fn(): array => $this->partner?->segments->pluck('uuid')->all() ?? []);
    }

    public function scopeAvailableForPrice(Builder $builder, string $subscription): void
    {
        $builder->with('subscribe')
            ->whereHas('subscribe', function ($q) use ($subscription) {
                $q->where(function ($query) use ($subscription) {
                    $query->where($subscription, 1);
                });
            })
            ->where('is_checked', 1);
    }

    public function profileRealization():BelongsTo
    {
        return $this->belongsTo(ProfileRealization::class, 'unp', 'unp');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'unp_contractor', 'unp');
    }

    public function saleProducts():HasManyThrough
    {
        return $this->hasManyThrough(
            SaleProduct::class,
            Sale::class,
            'unp_contractor',
            'sale_id',
            'unp',
            'id'
        );
    }

    public function returnSales():HasMany
    {
        return $this->hasMany(ReturnSale::class, 'unp', 'unp');
    }
}
