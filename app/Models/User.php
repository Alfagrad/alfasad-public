<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * App\User
 *
 * @property int $id
 * @property int $role_id
 * @property string $name
 * @property string $email
 * @property string $avatar
 * @property int $site_role
 * @property string $password
 * @property string $remember_token
 * @property bool $is_active
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @property-read \App\Profile $profile
 * @method static \Illuminate\Database\Query\Builder|\App\User whereAvatar($value)
 * @method static \Illuminate\Database\Query\Builder|\App\User whereCreatedAt($value)
 * @method static \Illuminate\Database\Query\Builder|\App\User whereEmail($value)
 * @method static \Illuminate\Database\Query\Builder|\App\User whereId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\User whereIsActive($value)
 * @method static \Illuminate\Database\Query\Builder|\App\User whereName($value)
 * @method static \Illuminate\Database\Query\Builder|\App\User wherePassword($value)
 * @method static \Illuminate\Database\Query\Builder|\App\User whereRememberToken($value)
 * @method static \Illuminate\Database\Query\Builder|\App\User whereRoleId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\User whereSiteRole($value)
 * @method static \Illuminate\Database\Query\Builder|\App\User whereUpdatedAt($value)
 * @mixin \Eloquent
 */

class User extends Authenticatable implements FilamentUser
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'site_role',
        'avatar'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function cartOrders(): HasManyThrough
    {
        return $this->hasManyThrough(CartOrder::class, Profile::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(UserVisit::class);
    }

    public function yandexUids(): HasMany
    {
        return $this->hasMany(YandexUid::class);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role_id, [1]);
    }

    public function isEmployee(): bool
    {
        return $this->role_id !== 2;
    }

    public function isAvailable(): bool
    {
        return $this->profile?->conditions->available() ?? false;
    }

    public function isCan($abilities = [], $arguments = []): bool
    {
        $result = match ($abilities) {
            'createItem' => auth()->check(),
            default => null
        };
        if (!is_null($result)) {
            return $result;
        }
        return parent::can($abilities, $arguments);
    }

    public function isMe(): bool
    {
        return $this->email == config('settings.mail_developer');
    }

    public function isUser(): bool
    {
        return in_array($this->role_id, [2]);
    }

    public function can($abilities = [], $arguments = []): void
    {
        throw_if(!$this->isCan(...func_get_args()), AuthorizationException::class);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role_id === 9;
    }

    public function siteRole(): Attribute
    {
        // todo вероятнее всего убрать это поле из базы
        return Attribute::make(
            set: fn(string $role): string => $role == 'Клиент' ? '111' : '222'
        );
    }
}
