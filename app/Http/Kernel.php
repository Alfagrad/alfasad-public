<?php

namespace App\Http;

use App\Http\Middleware\AgreementDefaultMiddleware;
use App\Http\Middleware\CheckEmployee;
use App\Http\Middleware\CheckPartnerMiddleware;
use App\Http\Middleware\CheckUtUath;
use App\Http\Middleware\CookieConsetFilter;
use App\Http\Middleware\UtXmlToArray;
use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [
        \Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode::class,
        // \App\Http\Middleware\RedirectSpecificUrl::class,

    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\YandexUidMiddleware::class,
            CheckPartnerMiddleware::class,
            CookieConsetFilter::class,
            AgreementDefaultMiddleware::class,
            //            DebugbarEnabled::class
        ],

        'api' => [
            'throttle:60,1',
            'bindings',
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'precognitive' => \Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests::class,
        'signed' => \App\Http\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,





        //        'auth' => \Illuminate\Auth\Middleware\Authenticate::class,
        //        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        //        'bindings' => \Illuminate\Routing\Middleware\SubstituteBindings::class,
        //        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        //        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        //        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'check.admin' => \App\Http\Middleware\CheckAdmin::class,
        'check.price_token' => \App\Http\Middleware\CheckPriceToken::class,
        'check.role' => \App\Http\Middleware\CheckRole::class,
        'check.me' => \App\Http\Middleware\CheckMe::class,
        'check.ut_auth' => CheckUtUath::class,
        'check.employee' => CheckEmployee::class,

        'ut.xml_to_array' => UtXmlToArray::class,
        'add.cache_control' => \App\Http\Middleware\AddCacheControlHeader::class,
        // 'yandex.uid' => \App\Http\Middleware\YandexUidMiddleware::class,
    ];
}
