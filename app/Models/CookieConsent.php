<?php

namespace App\Models;

use App\Enums\CookieConsents;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cookie;

/**
 * @method static Builder suitable()
 */
class CookieConsent extends Model
{

    protected $fillable = ['profile_id', 'ip', 'token', 'session_id', 'status', 'date'];

    protected $casts = ['status' => CookieConsents::class, 'date' => 'datetime'];

    protected $attributes = ['status' => 'pending'];

    public $timestamps = false;

    public function scopeSuitable(Builder $query, ?string $token = null): Builder
    {
        return $query->where(function (Builder $q) use ($token): void {
            // if (auth()->check()) {
            //     $q->where('profile_id', profile()->id);
            // } else {
            $q->where('token', $token ?? Cookie::get('cookie_consent_token'));
            // }
        })
            ->orderByDesc('id');
    }
}
