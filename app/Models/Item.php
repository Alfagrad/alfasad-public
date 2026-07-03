<?php

namespace App\Models;

use App\Casts\AmountCast;
use App\Casts\Benefit;
use App\Casts\JsonRelation;
use App\Casts\JsonRelationValues;
use App\Casts\Price;
use App\Casts\ValueObject;
use App\Enums\Quality;
use App\Models\Attribute as AttributeModel;
use App\Models\Characteristics\SinglePower;
use App\Models\Collections\Items;
use App\Models\Mutators\Item\CartMutator;
use App\Models\Mutators\Item\CharacteristicMutator;
use App\Models\Mutators\Item\DiscountMutator;
use App\Models\Mutators\Item\ImageMutator;
use App\Models\Mutators\Item\PriceMutatorNew;
use App\Models\Mutators\Item\RelatedMutator;
use App\Models\Mutators\Item\SegmentMutator;
use App\Enums\SegmentsNomenclature;
use App\Models\Price as ModelsPrice;
use App\Models\Renders\ItemRender;
use App\Models\Traits\Item\AmountScopes;
use App\Models\Traits\Item\AttributeScopes;
use App\Models\Traits\Item\BrandScopes;
use App\Models\Traits\Item\DiscountScopes;
use App\Models\Traits\Item\PriceScopes;
use App\Support\ValueObjects\DimensionValueObject;
use App\Support\ValueObjects\EquipmentValueObject;
use App\Support\ValueObjects\IsAdjustableValueObject;
use App\Support\ValueObjects\IsComponentValueObject;
use App\Support\ValueObjects\MoreAboutValueObject;
use App\Support\ValueObjects\QualityValueObject;
use App\Support\ValueObjects\WeightValueObject;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * @property-read PriceMutatorNew $price
 */
class Item extends Model
{

    use AmountScopes;
    use AttributeScopes;
    use BrandScopes;
    use DiscountScopes;
    use PriceScopes;

    protected $primaryKey = 'uuid';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id_1c',
        'uuid',
        'category_id_1c',
        'category_uuid',
        'nomenclature_type_uuid',
        'type',
        'edition',
        'name',
        'main_product_type',
        'main_product_model',
        'synonyms',
        'content',
        'more_about',
        'apply',
        'equipment',
        'brand_uuid',
        'price_group_uuid',
        'factory',
        'country',
        'vendor_code',
        'barcode',
        'codeTNVD',
        'packaging',
        'weight',
        'netto',
        'width',
        'depth',
        'height',
        'life_time',
        'guarantee_period',
        'forget_buy',
        'buy_with',
        'cheap_goods',
        'video',
        'cert_name',
        'cert_end_date',
        'image',
        'image_mid',
        'image_sm',
        'analogue_container_uuid'
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'amount' => AmountCast::class,
        'edition' => 'integer',
        'expected_date' => AmountCast::class,
        'equipment' => ValueObject::class . ':' . EquipmentValueObject::class,
        'more_about' => ValueObject::class . ':' . MoreAboutValueObject::class,
        'packaging' => 'integer',
        'certificate_exp' => 'date',
        'price_opt_raw' => Price::class,
        'price_opt_d' => Price::class,
        'price_opt' => Price::class,
        'price_opt_undiscounted' => Price::class,
        'price_mr' => Price::class,
        'price_mr_undiscounted' => Price::class,
        'quality' => ValueObject::class . ':' . QualityValueObject::class,
        'amounts_json' => JsonRelation::class,
        'analogues_json' => JsonRelation::class,
        'attributes_json' => JsonRelation::class,
        'characteristics_json' => JsonRelation::class . ':uuid',
        'guides_json' => JsonRelation::class,
        'images_json' => JsonRelationValues::class,
        'prices_json' => JsonRelation::class,
        'segments_json' => JsonRelation::class,
        'benefit' => Benefit::class,
        'weight' => ValueObject::class . ':' . WeightValueObject::class,
    ];

    protected array $defaults = [
        'packaging' => 1
    ];

    public function newCollection(array $models = [])
    {
        return new Items($models);
    }

    public function __get($key): mixed
    {
        return parent::__get($key) ?? (!in_array($key, array_merge($this->fillable, $this->guarded)) ? $this->attribute($key) : null);
        // ?? (method_exists($this, $key) ? ($this->$key)() : null);
    }

    /*
     * Relations
     */
    public function analogue_container(): BelongsTo
    {
        return $this->belongsTo(AnalogueContainer::class);
    }

    public function agreements(): BelongsToMany
    {
        return $this->belongsToMany(Agreement::class)->withPivot(['price_rub', 'formula']);
    }

    public function analogs()
    {
        return $this->hasMany(Item::class, 'analogue_container_uuid', 'analogue_container_uuid')
            ->where('uuid', '!=', $this->uuid);
    }


    public function amounts(): BelongsToMany
    {
        return $this->belongsToMany(Amount::class)->withPivot('value')->withTimestamps();
    }

    public function attributes(): BelongsToMany
    {
        return $this->belongsToMany(AttributeModel::class)->withPivot('value')->withTimestamps();
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function characteristics(): BelongsToMany
    {
        return $this->belongsToMany(Characteristic::class)->withPivot('value')->withTimestamps();
    }

    public function cheaps(): BelongsToMany
    {
        return $this->belongsToMany(Item::class, 'cheap_item', 'item_uuid', 'cheap_uuid')
            ->withTimestamps()
            ->available()
            ->availableAmount();
    }

    public function cheap_original(): BelongsToMany
    {
        return $this->belongsToMany(Item::class, 'cheap_item', 'cheap_uuid', 'item_uuid')->withTimestamps();
    }

    public function competitors(): HasMany
    {
        return $this->hasMany(CompetitorTest::class, 'item_id_1c', 'id_1c');
    }

    public function disc(): BelongsToMany
    {
        return $this->belongsToMany(Discount::class)
            ->available()
            ->withTimestamps();
    }

    public function discounts(?array $segmentPartnerUuids = null): BelongsToMany
    {
        return $this->belongsToMany(Discount::class)
            ->activeDate()
            ->available()
            ->withPivot('agreement_uuid', 'date_start', 'date_end')
            ->with(['conditions', 'values'])
            ->withTimestamps();
    }

    public function discountsForAll(): Collection
    {
        return Discount::available()->forAll()->get();
    }

    public function discountsAvailable(?array $segmentPartnerUuids = null): Attribute
    {
        return Attribute::make(
            fn(): Collection => $this->discount->available()
        );
    }

    public function guides(): HasMany
    {
        return $this->hasMany(ItemGuide::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ItemImage::class)->orderBy('image');
    }

    public function images_main(): HasOne
    {
        return $this->hasOne(ItemImage::class)->orderBy('image');
    }

    public function price_group(): BelongsTo
    {
        return $this->belongsTo(PriceGroup::class);
    }

    public function prices(): BelongsToMany
    {
        return $this->belongsToMany(ModelsPrice::class)->select('slug', 'item_price.value')->withPivot('value')->withTimestamps();
    }

    public function price_types(): BelongsToMany
    {
        return $this->belongsToMany(
            PriceType::class,
            'item_price_type',
            'item_uuid',
            'price_type_uuid'
        )
            ->withPivot('value')
            ->wherePivot('value', '>', 0)
            ->withTimestamps();
    }

    public function pricesType(): BelongsToMany
    {
        return $this->belongsToMany(
            PriceType::class,
            'item_price_type',
            'item_uuid',
            'type_price_uuid'
        )
            ->withPivot('value')
            ->wherePivot('value', '>', 0)
            ->withTimestamps();
    }



    public function receipts(): BelongsToMany
    {
        return $this->belongsToMany(Receipt::class)->withPivot('count')->wherePivot('count', '>', 0)->withTimestamps();
    }

    public function schemes(): BelongsToMany
    {
        return $this->belongsToMany(Scheme::class)->withTimestamps();
    }

    public function segments(): BelongsToMany
    {
        return $this->belongsToMany(SegmentNomenclature::class)->withTimestamps();
    }

    public function spare_schemes(): BelongsToMany
    {
        return $this->belongsToMany(Scheme::class, 'scheme_spare', 'spare_uuid');
    }

    public function spare_items(): Builder
    {
        $schemes = $this->spare_schemes()->pluck('uuid')->all();

        $builder = $this->whereHas('schemes', fn(Builder $query): Builder => $query->whereIn('uuid', $schemes))
            ->whereHas('attributes', function (Builder $query): Builder {
                return $query->where('attribute_id', 13)->where('value', 'Новый');
            });

        return $builder;
    }


    /*
     * Accessors
     */
    public function analogues(): Attribute
    {
        return Attribute::make(
            fn(): Collection => $this->analogue_container?->items()
            ->where('uuid', '!=', $this->uuid)
            ->inAmount()
            ->get() ?? collect()
        );
    }

    public function cart(): Attribute
    {
        return Attribute::make(fn(): CartMutator => new CartMutator($this, $this->pivot?->count ?? 0));
    }

    public function cartSumPrice(): Attribute
    {
        return Attribute::make(get: fn(): float => $this->cart->price());
    }

    public function cartSumWeight(): Attribute
    {
        return Attribute::make(get: fn(): float => $this->cart->weight());
    }

    public function certName(): Attribute
    {
        return Attribute::make(get: fn(?string $value): string => $value == 'Не подлежит обязательной сертификации' ? $value : '');
    }

    public function characteristic(): Attribute
    {
        return Attribute::make(get: fn(): CharacteristicMutator => new CharacteristicMutator($this));
    }

    public function dimension(): Attribute
    {
        return Attribute::make(get: fn(?string $value, array $attributes): DimensionValueObject => new DimensionValueObject($attributes['depth'], $attributes['width'], $attributes['height']));
    }

    public function discountValue(): Attribute
    {
        return Attribute::make(fn(): Collection => $this->discounts()->where('is_hide', '!=', 1)->get()->map->values->collapse()->sortBy([['condition'], ['value']]));
    }

    public function discount(): Attribute
    {
        return Attribute::make(fn(): DiscountMutator => new DiscountMutator($this));
    }

    public function isAdjustable(): Attribute
    {
        return Attribute::make(fn(?string $value): IsAdjustableValueObject => new IsAdjustableValueObject($value));
    }

    private static ?Collection $adjustableUuids = null;

    public function hasAdjustable(): bool
    {
        self::$adjustableUuids ??= DB::table('attribute_item')
            ->where('attribute_id', 4)
            ->pluck('item_uuid')
            ->flip();

        return self::$adjustableUuids->has($this->uuid);
    }

    public function isComponent(): Attribute
    {
        return Attribute::make(fn(?string $value): IsComponentValueObject => new IsComponentValueObject($value ?? $this->attributes_json['is_component']?->value ?? 0));
    }

    public function isConsumable(): Attribute
    {
        return Attribute::make(fn(): bool => in_array($this->category_uuid, app('consumables')));
    }

    public function isSpare(): Attribute
    {
        return Attribute::make(fn(): bool => in_array($this->category_uuid, app('spares')));
    }

    public function markup(): Attribute
    {
        /** TODO: возможно проверить отсечку по минимальной цене */
        // $opt = $this->price->opt();
        // $mr = $this->price->mr();
        $opt = $this->price_opt->price();
        $mr = $this->price_mr->price();
        return Attribute::make(
            fn(): float => round(
                $opt > 0 && $mr > 0
                    ? ($mr / $opt - 1) * 100
                    : 0
            )
        );
    }



    public function price(): Attribute
    {
        return Attribute::make(fn(): PriceMutatorNew => new PriceMutatorNew($this));
    }

    public function image(): Attribute
    {
        return Attribute::make(fn(?string $value, array $attributes): ImageMutator => new ImageMutator($attributes, $this->images_json[0] ?? (object)[]));
    }

    public function related(): Attribute
    {
        return Attribute::make(fn(): RelatedMutator => new RelatedMutator($this));
    }

    public function render(): Attribute
    {
        return Attribute::make(fn(mixed $value): ItemRender => new ItemRender($value, $this));
    }

    public function segment(): Attribute
    {
        return Attribute::make(fn(): SegmentMutator => new SegmentMutator($this));
    }

    public function video(): Attribute
    {
        return Attribute::make(function (?string $value = ''): string {
            $youtube_array = array_diff(explode(';', trim($value ?? '')), ['', null, false]);
            $youtube_code = '';

            foreach ($youtube_array as $youtube_link) {
                if (count(explode('=', $youtube_link)) > 1)
                    $youtube_code .= explode('=', $youtube_link)[1];
                elseif (count(explode('.be/', $youtube_link)) > 1)
                    $youtube_code .= explode('.be/', $youtube_link)[1] . ';';
                elseif (count(explode('shorts/', $youtube_link)) > 1)
                    $youtube_code .= explode('shorts/', $youtube_link)[1] . ';';
            }

            return $youtube_code;
        });
    }

    /*
     * Scopes
     */

    public function scopeAvailable(Builder $query): Builder
    {
        return $query
            ->whereExistsId()
            ->whereDoesntHaveAttribute('is_hide');
    }

    public function scopeAvailableAmount(Builder $query): Builder
    {
        return $query->whereExistsAmount();
    }
    public function getQuantityStepAttribute(): int
    {
        $attributes = $this->relationLoaded('attributes')
            ? $this->getRelation('attributes')
            : $this->attributes()->get();


        $attr = $attributes->firstWhere('ut_slug', 'quantity_step');

        return (int) ($attr?->pivot?->value ?? 1);
    }

    public function scopeAvailableForPrice(Builder $query, bool|null $includeLogisticsStage = false): Builder
    {
        $exceptUuids = Cache::remember('exceptUuids', now()->addDay(), function () {
            // Ууиды категорий запчастей и уценки
            $exceptUuids = [
                '60a20dc7-681c-11ea-a6af-005056a09eb1',
                'a5ce6cb5-6b98-11eb-a44d-005056a06ba2',
                'e78e9e6e-241b-11eb-9142-005056a06ba2',
                '5eb5ce70-addc-11ed-94ea-000c2964dab3',
                'a6ca5911-addc-11ed-94ea-000c2964dab3',
                'b3c35c11-8776-11ed-9afb-000c290cff57'
            ];

            $exceptUuids = array_merge(
                $exceptUuids,
                Category::w('6c93028a-681c-11ea-a6af-005056a09eb1')->first()->withChilds()->flatChilds->flat()->pluck('uuid')->all()
            );

            $exceptUuids = array_merge(
                $exceptUuids,
                Category::w('9c53fe03-681c-11ea-a6af-005056a09eb1')->first()->withChilds()->flatChilds->flat()->pluck('uuid')->all()
            );

            return $exceptUuids;
        });

        return $query
            ->available()
            ->notCheap()
            ->when(
                $includeLogisticsStage,
                fn($query) => $query->inStockOrDelivering(),
                fn($query) => $query->availableAmount(),
            )
            ->where(function ($query) use ($exceptUuids) {
                $query->whereHas('segments', function ($q) {
                    $q->where('segment_nomenclature_uuid', SegmentsNomenclature::Spares->value);
                })->orWhereNotIn('category_uuid', $exceptUuids);
            })
            ->whereHasPivot('attributes', 'in_price')
            ->whereDoesntHavePivot('attributes', 'in_archive')
            ->whereDoesntHavePivot('attributes', 'is_component');
    }

    public function scopeAvailableForPriceWithReservedItems(Builder $query, string $partneruuid): Builder
    {
        $exceptUuids = Cache::remember('exceptUuids', now()->addDay(), function () {
            // Ууиды категорий запчастей и уценки
            $exceptUuids = [
                '60a20dc7-681c-11ea-a6af-005056a09eb1', // Запасные части для мотокос
                'a5ce6cb5-6b98-11eb-a44d-005056a06ba2', // Запасные части для бензопил
                'e78e9e6e-241b-11eb-9142-005056a06ba2', // Запасные части для двигателей
                '5eb5ce70-addc-11ed-94ea-000c2964dab3', // Запчасти к сепараторам, маслобойкам РФ
                'a6ca5911-addc-11ed-94ea-000c2964dab3', // Запчасти к доильным аппаратам РФ
                'b3c35c11-8776-11ed-9afb-000c290cff57', // Запчасти для кормоизмельчителей РФ
            ];

            // Запчасти для инструмента
            $exceptUuids = array_merge(
                $exceptUuids,
                Category::w('6c93028a-681c-11ea-a6af-005056a09eb1')->first()->withChilds()->flatChilds->flat()->pluck('uuid')->all()
            );

            // Запчасти для инструмента
            $exceptUuids = array_merge(
                $exceptUuids,
                Category::w('9c53fe03-681c-11ea-a6af-005056a09eb1')->first()->withChilds()->flatChilds->flat()->pluck('uuid')->all()
            );

            return $exceptUuids;
        });

        // UUID категорий запчастей, товары из которых должны выгружаться без условий, применяемых для других запчастей
        $forcedCategoryUuids = [
            '60a20dc7-681c-11ea-a6af-005056a09eb1', // Запасные части для мотокос
            'a5ce6cb5-6b98-11eb-a44d-005056a06ba2', // Запасные части для бензопил
            'e78e9e6e-241b-11eb-9142-005056a06ba2', // Запасные части для двигателей
        ];

        return $query
            ->available()
            ->notCheap()
            ->whereExistsSomeAmountOrReserve('amount', $partneruuid)
            ->where(fn(Builder $query) => $query
                ->whereHas(
                    'segments',
                    fn(Builder $query) => $query->where('segment_nomenclature_uuid', SegmentsNomenclature::Spares),
                )
                ->orWhereIn('category_uuid', $forcedCategoryUuids)
                ->orWhereNotIn('category_uuid', $exceptUuids))
            ->whereHasPivot('attributes', 'in_price')
            ->whereDoesntHavePivot('attributes', 'in_archive')
            ->where(fn(Builder $query) => $query
                ->whereDoesntHavePivot('attributes', 'is_component')
                ->orWhereIn('category_uuid', $forcedCategoryUuids));
    }

    public function scopeWhereExistsCategory(Builder $query): Builder
    {
        return $query->whereNotNull('category_uuid');
    }

    public function scopeWhereExistsId(Builder $query): Builder
    {
        return $query->whereNotNull('items.id_1c');
    }

    public function scopeWhereExistsAmount(Builder $query): Builder
    {
        return $query->where(fn(Builder $query): Builder => $query->whereExistsSomeAmount('amount'));
    }

    public function scopeWhereExistsExpected(Builder $query): Builder
    {
        return $query->where(fn(Builder $query): Builder => $query->whereExistsSomeAmount('expected'));
    }

    public function scopeWhereExistsPrice(Builder $query): Builder
    {
        $priceSegment = profile()->price_segment;

        return $query
            ->where(fn(Builder $query): Builder =>
            $query->where(fn(Builder $query): Builder => $query->whereExistsSomePrice($priceSegment->usds()))
                ->orWhere(fn(Builder $query): Builder => $query->whereExistsSomePrice($priceSegment->rubs())))
            ->where(fn(Builder $query): Builder =>
            $query->where(fn(Builder $query): Builder => $query->whereExistsSomePrice('price_mr_usd'))
                ->orWhere(fn(Builder $query): Builder => $query->whereExistsSomePrice('price_mr_rub')));
    }

    protected function scopeWhereExistsSomeAmount(Builder $query, string $amountName): Builder
    {
        return $query->whereHas(
            'amounts',
            fn(Builder $query): Builder =>
            $query->where('slug', $amountName)->where('amount_item.value', '>', 0)
        );
    }

    protected function scopeInStockOrDelivering(Builder $query): Builder
    {
        return $query->whereHas('amounts', fn($query) => $query
            ->where(fn($query) => $query
                ->where('slug', 'amount')
                ->where('amount_item.value', '>=', 0))
            ->orWhere(fn($query) => $query
                ->where('slug', 'logistics_stage')
                ->whereNot('amount_item.value', 'Нет проектов')),
        );
    }

    public function reserves(): HasMany
    {
        return $this->hasMany(Reserve::class, 'item_uuid', 'uuid');
    }

    protected function scopeWhereExistsSomeAmountOrReserve(Builder $query, string $amountName, string $partneruuid): Builder
    {
        return $query->where(function ($query) use ($amountName, $partneruuid): Builder {
            $query->whereHas(
                'amounts',
                function (Builder $q) use ($amountName) {
                    return $q->where('slug', $amountName)
                        ->where('amount_item.value', '>', 0);
                }
            )
            ->orWhereHas(
                'reserves',
                function (Builder $q) use ($partneruuid) {
                    return $q->where('reserve_amount', '>', 0)
                        ->where('partner_uuid', '=', $partneruuid);
                }
            );

            return $query;
        });
    }

    protected function scopeWhereExistsSomePrice(Builder $query, array|string $priceName): Builder
    {
        // return $query;
        $method = is_array($priceName) ? 'whereIn' : 'where';
        return $query->whereHas(
            'prices',
            fn(Builder $query): Builder =>
            $query->$method('slug', $priceName)->where('item_price.value', '>', 0)
        );
    }

    public function scopeWhereAmount(Builder $query, string $amountSlug, $operator = null, $value = null): Builder
    {
        return $this->wherePivotValue('amounts', $amountSlug, $operator, $value);
    }

    public function scopeWhereAttribute(Builder $query, string $attributeSlug, $operator = null, $value = null): Builder
    {
        return $query->wherePivotValue('attributes', $attributeSlug, $operator, $value);


        if ($operator !== '=') {
            $query->whereHasAttribute($attributeSlug, $operator, $value);
            $query->orWhere(fn($query) => $query->whereDoesntHaveAttribute($attributeSlug));
        } elseif ($value === 0) {
            $query->whereDoesntHaveAttribute($attributeSlug);
        } else {
            $query->whereHasAttribute($attributeSlug, $operator, $value);
        }
        return $query;
    }

    public function scopeWithAllRelations(Builder $query): Builder
    {
        return $query->withCount('schemes')->with(['amounts', 'attributes', 'characteristics', 'cheaps', 'discounts', 'discounts.conditions', 'discounts.values', 'guides', 'images', 'prices', 'category']);
    }

    public function scopeWithCatalogueRelations(Builder $query): Builder
    {
        return $query
            ->select('items.id_1c', 'items.uuid', 'items.category_uuid', 'items.name', 'items.price_group_uuid', 'analogue_container_uuid')
            ->withCount('schemes')->with([
                'amounts' => fn(BelongsToMany $q): BelongsToMany => $q->whereIn('slug', ['amount', 'expected', 'expected_date']),
                'analogue_container.items',
                'attributes' => fn(BelongsToMany $q): BelongsToMany => $q->whereIn('slug', ['is_adjustable', 'is_new_item', 'is_importer', 'quality']),
                'characteristics' => fn(BelongsToMany $q): BelongsToMany => $q->whereIn('uuid', [app(SinglePower::class)->uuid()]),
                'cheaps',
                'cheaps.prices',
                'discounts',
                'discounts.conditions',
                'discounts.values',
                'guides',
                'images_main',
                // 'images' => fn(HasMany $q): HasMany => $q->take(1),
                'prices' => fn(BelongsToMany $q): BelongsToMany => $q->whereIn('slug', profile()->price_segment->allPrices()),
                'segments'
            ]);
    }

    public function scopeAsd(Builder $query, string $relation, string $relatedSlug,  $operator = null, $value = null, string $relatedColumn = 'slug', string $pivotColumn = 'value'): Builder
    {
        return $query->whereHasPivot($relation, $relatedSlug, $operator, $value);
    }

    public function scopeWherePivotValue(Builder $query, string $table, string $relatedSlug,  $operator = null, $value = null, string $relatedColumn = 'slug', string $pivotColumn = 'value'): Builder
    {
        [$operator, $value] = $this->getOperatorAndValue($operator, $value);


        if ($operator !== '=') {
            $query->whereHasPivotValue($table, $relatedSlug, $operator, $value);
            $query->orWhere(fn($query) => $query->whereDoesntHavePivotValue($table, $relatedSlug));
        } elseif ($value === 0) {
            $query->whereDoesntHavePivotValue($table, $relatedSlug);
        } else {
            $query->whereHasPivotValue($table, $relatedSlug, $operator, $value);
        }
        return $query;
    }

    public function scopeWhereHasPivotValue(Builder $query, string $table, string $relatedSlug, $operator = null, $pivotValue = null, string $relatedColumn = 'slug', string $pivotColumn = 'value'): Builder
    {
        $table = str($table)->plural()->toString();

        return $query->whereHas($table, fn(Builder $query): Builder => $query->where($relatedColumn, $relatedSlug)->where($pivotColumn, $operator, $pivotValue));
    }

    public function scopeWhereHasSegment(Builder $query, string|SegmentsNomenclature $segment): Builder
    {
        $segment = is_string($segment) ? $segment : $segment->value;
        return $query->whereHas('segments', fn(Builder $q): Builder => $q->where('segment_nomenclatures.uuid', $segment));
    }

    public function scopeWhereDoesntHavePivotValue(Builder $query, string $table, string $relatedSlug, string $relatedColumn = 'slug'): Builder
    {
        $table = str($table)->plural()->toString();
        return $query->whereDoesntHave($table, fn(Builder $query): Builder => $query->where($relatedColumn, $relatedSlug));
    }

    protected function scopeWhereHasAttribute(Builder $query, string $attribute, string $operator, int|string $value = 1): Builder
    {
        return $query->whereHas('attributes', fn($query) => $query->where('slug', $attribute)->where('value', $operator, $value));
    }

    protected function scopeWhereDoesntHaveAttribute(Builder $query, string $attribute): Builder
    {

        return $query->whereDoesntHave('attributes', fn($query) => $query->where('slug', $attribute));
    }

    public function scopeCheap(Builder $builder): Builder
    {
        return $builder->whereHas('attributes', fn(Builder $q): Builder => $q->where('attributes.slug', 'quality')->where('attribute_item.value', Quality::Cheap->value));
    }

    public function scopeNotCheap(Builder $builder): Builder
    {
        return $builder->whereDoesntHave('attributes', fn(Builder $q): Builder => $q->where('attributes.slug', 'quality')->where('attribute_item.value', Quality::Cheap->value));
    }

    public function scopeNotInArchieve(Builder $builder): Builder
    {
        return $builder->whereDoesntHave('attributes', fn(Builder $q): Builder => $q->where('attributes.slug', 'in_archive')->where('attribute_item.value', 1));
    }

    public function scopeProduct(Builder $builder): Builder
    {
        return $builder->whereDoesntHavePivot('attributes', 'is_component');
    }

    public function scopeSpare(Builder $builder): Builder
    {
        return $builder->whereHasPivot('attributes', 'is_component');
    }

    public function scopeOutOfAmount(Builder $builder): Builder
    {
        return $builder->where(function(Builder $q) {
            $q->whereHas('amounts', fn(Builder $query): Builder =>
                $query->where('amounts.slug', 'amount')->where('amount_item.value', '<=', 0)
            )->orWhereDoesntHave('amounts', fn(Builder $query): Builder =>
                $query->where('amounts.slug', 'amount')
            );
        });
    }

    public function scopeInAmount(Builder $builder): Builder
    {
        return $builder->whereHas('amounts', fn(Builder $q): Builder => $q->where('amounts.slug', 'amount')->where('amount_item.value', '>', 0));
    }

    /*
     * Methods
     */

    public function addAttribute(AttributeModel|string $attribute, int|string $value = 1): array
    {
        if (is_string($attribute)) {
            $attribute = AttributeModel::firstOrCreate(['slug' => $attribute]);
        }
        return $this->attributes()->syncWithoutDetaching([$attribute->id => withTimestamps(['value' => $value])]);
    }

    public function attribute(string $key): ?string
    {
        return $this->attributes_json[$key]?->value ?? null;
    }

    public function characteristicCompare(): void
    {
        // if ($this->characteristics->count() > 0)
        // dd($this->characteristics->pluck('uuid'));
    }

    public function isHasCheaps(): bool
    {
        return false && $this->cheaps->count() && profile()->isDealer();
    }

    public function isWork(): bool
    {
        return $this->is_component->isWork();
    }

    public function saleProducts(): HasMany
    {
        return $this->hasMany(SaleProduct::class, 'uuid_product', 'uuid');
    }

    public function logisticStage(): string|null
    {
        return DB::table('amount_item')
            ->where('item_uuid', $this->uuid)
            ->where('amount_id', 6)
            ->value('value');
    }

    public function viewStats(): HasMany
    {
        return $this->hasMany(ItemViewStat::class, 'item_uuid', 'uuid');
    }
}
