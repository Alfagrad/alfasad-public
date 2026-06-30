<?php

namespace App\Providers;

use App\Models\Agreement;
use App\Models\Cart;
use App\Models\Debt;
use App\Models\Order;
use App\Models\Repair;
use App\Policies\AgreementPolicy;
use App\Policies\CartPolicy;
use App\Policies\DebtPolicy;
use App\Policies\OrderPolicy;
use App\Policies\RepairPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        Agreement::class => AgreementPolicy::class,
        Cart::class => CartPolicy::class,
        Debt::class => DebtPolicy::class,
        Order::class => OrderPolicy::class,
        Repair::class => RepairPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Gate::after(function ($user, $ability, $result, $arguments) {
        //     if ($result === false) {
        //         $policyClass = null;

        //         // Получаем модель из аргументов, если она передана
        //         if (!empty($arguments)) {
        //             $model = $arguments[0];
        //             $policyClass = Gate::getPolicyFor($model);
        //         }

        //         logger("Проверка политики не пройдена: {$ability}", [
        //             'policy_class' => $policyClass ? get_class($policyClass) : 'Policy не найдена',
        //             'user_id' => optional($user)->id,
        //             'arguments' => $arguments,
        //         ]);
        //     }
        // });
    }
}
