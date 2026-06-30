<?php

namespace App\Providers;

use App\Http\Kernel;
use App\Models\Discount;
use App\Objects\CartManager;
use App\Objects\CookieConsentManager;
use App\Repositories\CategoryRepository;
use App\Support\Orders\Orderable;
use Closure;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Repositories\NomenclatureTypeRepository;
use App\Repositories\SaleRepository;
use App\Repositories\ReturnItemsRepository;
use App\Repositories\ProfileOrdersRepository;
use App\Repositories\Interfaces\NomenclatureTypeRepositoryInterface;
use App\Repositories\Interfaces\SaleRepositoryInterface;
use App\Repositories\Interfaces\ReturnItemsRepositoryInterface;
use App\Repositories\Interfaces\ProfileOrdersRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    public $bindings = [
        NomenclatureTypeRepositoryInterface::class => NomenclatureTypeRepository::class,
        SaleRepositoryInterface::class => SaleRepository::class,
        ReturnItemsRepositoryInterface::class => ReturnItemsRepository::class,
        ProfileOrdersRepositoryInterface::class => ProfileOrdersRepository::class,
    ];

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        Blade::if('middleware', function (?string $route = null, ?string $url = null) {
            if ($route) {
                $router = request()->route();
            }
            if ($url) {
                try {
                    $router = app('router')->getRoutes()->match(app('request')->create($url));
                } catch (\Exception $e) {
                    logger(sprintf('%d - %s', $e->getCode(), $e->getMessage()));
                    return false;
                }
            }
            $middlewares = app(Kernel::class)->getRouteMiddleware();

            foreach ($router->middleware() as $middleware) {
                if (empty($middlewares[$middleware])) {
                    continue;
                }
                $result = app($middlewares[$middleware])->handle(request(), fn(): bool => true);
                if (!is_bool($result) || !$result) {
                    return false;
                }
            }
            return true;
        });

        Blade::if('policy', function (string $method, ?Model $model = null) {
            $policy = Gate::getPolicyFor($model);
            return $policy?->$method(user(), $model);
        });

        Blade::directive('highlight', function ($expression) {
            return "<?php echo app('highlight')->call($expression); ?>";
        });
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(CookieConsentManager::class);
        $this->app->singleton('consumables', function (): array {
            return CategoryRepository::consumables();
        });
        $this->app->singleton('spares', function (): array {
            return CategoryRepository::spares();
        });
        $this->app->singleton('isCanBuy', function (): bool {
            $profile = profile();
            return $profile->role->isClient()
                || ($profile->role->isService() && $profile->agreement()->first()?->isClientService);
        });

        $this->app->singleton('isManager', fn(): bool => user()->role_id === 5);

        $this->app->singleton('isClient', fn(): bool => profile()->role->isClient());
        $this->app->singleton('isService', fn(): bool => profile()->role->isService());
        $this->app->singleton('DiscountsForAll', function () {
            return Discount::available()->forAll()->get();
        });
        $this->app->singleton(CartManager::class, function () {
            return new CartManager;
        });
        $this->app->singleton('highlight', fn() => new \App\Support\Highlight());
        $this->app->bind(Orderable::class, function () {
            return match (true) {
                app('isService') => new \App\Support\Orders\Service(),
                default => new \App\Support\Orders\Dealer(),
            };
        });
    }
}
