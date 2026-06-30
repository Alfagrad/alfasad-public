<?php

use App\Events\Event;
use App\Helpers\ArrayHelper;
use App\Helpers\Path;
use App\Listeners\Listener;
use App\Models\Profile;
use App\Models\User;
use App\Objects\CartManager;
use App\Objects\CookieConsentManager;
use App\Objects\Price\Decorators\Agreement;
use App\Objects\Price\Decorators\Discount;
use App\Objects\Price\Decorators\Interfaces\PriceDecorable;
use App\Objects\Price\Decorators\Nds;
use App\Objects\Price\SettingsPrice;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;


if (!function_exists('agreement')) {
    function agreement(PriceDecorable $decorator, float $value = 0): PriceDecorable
    {
        return new Agreement($decorator, $value);
    }
}

if (!function_exists('arr')) {
    function arr(): Arr
    {
        return app(Arr::class);
    }
}

if (!function_exists('arrayHelper')) {
    function arrayHelper(array $array): ArrayHelper
    {
        return app(ArrayHelper::class, compact('array'));
    }
}

if (!function_exists('array_filter_recursive')) {
    function array_filter_recursive(array $input, callable $callback = null): array
    {
        // Если коллбэк не передан, используем встроенную функцию для проверки на пустое значение
        if ($callback === null) {
            $callback = function ($value) {
                return !empty($value);
            };
        }

        // Фильтруем массив
        $filtered = array_filter($input, $callback);

        // Рекурсивно применяем array_filter к подмассивам
        foreach ($filtered as &$value) {
            if (is_array($value)) {
                $value = array_filter_recursive($value, $callback);
            }
        }

        // Удаляем пустые массивы после рекурсивного фильтра
        return array_filter($filtered, function ($value) {
            return !(is_array($value) && empty($value));
        });
    }
}

if (!function_exists('array_level_up')) {
    function array_level_up(array $data): array
    {
        return array_merge(...array_values($data));
    }
}


if (!function_exists('array_key_rename')) {
    function array_key_rename(array &$array, string $oldKey, string $newKey): void
    {
        if (array_key_exists($oldKey, $array)) {
            $array[$newKey] = $array[$oldKey];
            unset($array[$oldKey]);
        }
    }
}

if (!function_exists('bladeContentOrValue')) {
    function bladeContentOrValue(mixed $slot): mixed
    {
        return is_object($slot) ? $slot->toHtml() : $slot;
    }
}

if (!function_exists('cartManager')) {
    function cartManager(): CartManager
    {
        return app(CartManager::class);
    }
}

if (!function_exists('cookieConsentManager')) {
    function cookieConsentManager(): CookieConsentManager
    {
        return app(CookieConsentManager::class);
    }
}

if (!function_exists('date_formated')) {
    function date_formated(string $date, string $format = 'd-m-Y'): string
    {
        return (new \Carbon\Carbon($date))->format($format);
    }
}

if (!function_exists('discount')) {
    function discount(PriceDecorable $decorator, float $value = 0): PriceDecorable
    {
        return new Discount($decorator, $value);
    }
}

if (!function_exists('discountFormula')) {
    function discountFormula(float $price, float $formula): float
    {
        return $price + $price * $formula / 100;
    }
}

if (!function_exists('_dd')) {
    function _dd(...$vars): void
    {
        if (isMe()) {
            dd(...$vars);
        }
    }
}

if (!function_exists('img')) {
    function img(string $name): string
    {
        return '/assets/img/' . $name;
    }
}

if (!function_exists('isMe')) {
    function isMe(): bool
    {
        $mails = [config('settings.mail_developer')];
        return auth()->check() && in_array(auth()->user()->email, $mails);
    }
}

if (!function_exists('isProd')) {
    function isProd(): bool
    {
        return config('app.is_prod') && !isMe();
    }
}

if (!function_exists('isTest')) {
    function isTest(): bool
    {
        return !config('app.is_prod') || isMe();
    }
}

if (!function_exists('isSynced')) {
    function isSynced(array $data): bool
    {
        return (count($data['attached']) + count($data['updated'])) > 0;
    }
}

if (!function_exists('me')) {
    function me(): Profile
    {
        return Profile::find(1982);
    }
}

if (!function_exists('minus')) {
    function minus(float $num): float
    {
        return -1 * abs($num);
    }
}

if (!function_exists('nds')) {
    function nds(PriceDecorable $decorator): PriceDecorable
    {
        return new Nds($decorator);
    }
}

if (!function_exists('percent')) {
    function percent(float $price, float $percent): float
    {
        return $price * (1 + $percent / 100);
    }
}

if (!function_exists('price')) {
    function price(float|null $price): string
    {
        return sprintf('%.2f', number_format($price, 2, '.', ''));
    }
}

if (!function_exists('priceSettings')) {
    function priceSettings(...$args): Settings
    {
        return new SettingsPrice(...$args);
    }
}

if (!function_exists('profile')) {
    function profile(bool $builder = false): \App\Models\Profile | \Illuminate\Database\Eloquent\Relations\HasOne
    {
        // todo проверить корректность
        $user = auth()->user();
        /* По какой-то причине в некоторых моментах теряется связь между Юзером и Профилем. Обновляем если нужно */
        // if (is_null($user->profile) || $user->profile->user_id !== $user->id) {
        //     $user->load('profile');
        // }
        return ($builder ? $user?->profile() : $user?->profile) ?? new Profile;
    }
}


if (!function_exists('setting')) {
    function setting($key)
    {
        return cache()->remember($key, 60 * 60, fn() => \App\Models\Setting::where('key', $key)->first()?->value);
    }
}

if (!function_exists('nowTime')) {
    function nowTime(string $format = 'H:i:s'): string
    {
        return now()->format($format);
    }
}

if (!function_exists('trimArray')) {
    function trimArray(array|string $data): array|string
    {
        return is_string($data)
            ? trim($data)
            : array_map('trim', $data);
    }
}

if (!function_exists('tryCatch')) {
    function tryCatch(callable $function)
    {
        try {
            return call_user_func($function);
        } catch (\Exception $e) {
            logger()->error($e->getMessage());
            abort($e->getCode(), $e->getMessage());
        }
    }
}


if (!function_exists('objectToArray')) {
    function objectToArray(object $data): array
    {
        $data = json_decode(json_encode($data), TRUE);
        array_walk_recursive($data, function (string &$arrValue, string $arrKey): void {
            $arrValue = trim($arrValue);
        });
        return $data;
    }
}

if (!function_exists('array_wrap_if_single')) {
    function array_wrap_if_single(array|string $data): array
    {
        return is_string($data) || !array_is_list($data) ? [$data] : $data;
    }
}

if (!function_exists('array_is_multidimensional')) {
    function array_is_multidimensional($data): bool
    {
        return is_array($data) && (count($data) == count($data, COUNT_RECURSIVE));
    }
}

if (!function_exists('array_is_assoc')) {
    function array_is_assoc($data): bool
    {
        return is_array($data) && array_keys($data) !== range(0, count($data) - 1);
    }
}

if (!function_exists('array_multi_unique')) {
    function array_multi_unique(array $data): array
    {
        return array_map("unserialize", array_unique(array_map("serialize", $data)));
    }
}

if (!function_exists('errorText')) {
    function errorText(string $error): string
    {
        return trim($error . '. Пожалуйста попробуйте еще раз или свяжитесь с вашим менеджером');
    }
}

if (!function_exists('errors')) {
    function errors(array|null|string $errors = null): ?\Illuminate\Support\Collection
    {
        if (!$errors) {
            return session()->get('customErrors', collect());
        }
        session()->flash('customErrors', collect((array)$errors));
        return null;
    }
}

if (!function_exists('listener')) {
    function listener(Listener $listener, Event $event): void
    {
        $listener->handle($event);
    }
}

if (!function_exists('path')) {
    function path(): Path
    {
        return app(Path::class);
    }
}

if (!function_exists('roundToNear')) {
    function roundToNear(float $digit, float $precission = 0.01): float
    {
        return $digit;
        $return = floor($digit + 1);
        if (round($return - $digit, 2) <= $precission) {
            return $return;
        }
        $return = floor($digit);
        if (round($digit - $return, 2) <= $precission) {
            return $return;
        }
        return $digit;
    }
}

if (!function_exists('withTimestamps')) {
    function withTimestamps(array $data): array
    {
        $data['created_at'] = now();
        $data['updated_at'] = now();
        return $data;
    }
}

if (!function_exists('user')) {
    function user(): User
    {
        return auth()->user() ?? new User;
    }
}

if (!function_exists('utConfigPath')) {
    function utConfigPath(string $key): string
    {
        try {
            return call_user_func($function);
        } catch (\Exception $e) {
            Log::info($e->getMessage());
            abort(500, $e->getMessage());
        }
    }
}

if (!function_exists('zero')) {
    function zero(?float $num): float
    {
        return (float)max($num, 0);
    }
}

//if (! function_exists('addError')) {
//    function addError(array|string $messages, string $key = 'default'): void
//    {
//        $errors = session('errors', ($newBag = new \Illuminate\Support\ViewErrorBag()));
//
//        if (! $errors instanceof (get_class($newBag))) {
//            $errors = $newBag;
//        }
//
//        $bag = $errors->getBags()['default'] ?? new \Illuminate\Support\MessageBag();
////        $bag->add($key, $messages);
//        foreach ((array)$messages as $message) {
//            $bag->add($key, $message);
//        }
//
//
//        session()->flash(
//            'errors', $errors->put('default', $bag)
//        );
//    }
//}



//if (! function_exists('isService')) {
//    function isService(): bool
//    {
//        return profile()->role == 'Сервис';
//    }
//}
