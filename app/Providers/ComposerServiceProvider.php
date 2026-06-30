<?php

namespace App\Providers;

use App\Http\ViewComposers\AgreementComposer;
use App\Http\ViewComposers\AgreementsComposer;
use App\Http\ViewComposers\CartComposer;
use App\Http\ViewComposers\CatalogComposer;
use App\Http\ViewComposers\ItemAmountStringComposer;
use App\Http\ViewComposers\LeftMenuComposer;
use Illuminate\Support\ServiceProvider;
use App\Http\ViewComposers\CarrencyRateComposer;
use App\Http\ViewComposers\CatalogueComposer;
use App\Http\ViewComposers\CompetitorComposer;
use App\Http\ViewComposers\FeedbacksComposer;
use App\Http\ViewComposers\PriceSegmentComposer;
use App\Http\ViewComposers\PriceSettingsComposer;
use App\Http\ViewComposers\PromoComposer;
use App\Http\ViewComposers\RepairsHeaderComposer;
use Illuminate\View\View;

class ComposerServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        view()->composer('*', fn(View $view): View => $view->with(['authed' => auth()->check()]));
        view()->composer(['components.item.competitors'], CompetitorComposer::class);
        view()->composer(['components.agreements'], AgreementsComposer::class);
        view()->composer(['components.profile.price-settings'], PriceSettingsComposer::class);
        view()->composer(['includes.headers.header', 'components.item.right_page', 'item.line.item', 'components.item.count', 'components.catalogue.actions.base', 'components.item.buy_block'], FeedbacksComposer::class);
        view()->composer(['components.promo'], PromoComposer::class);
        view()->composer(['*'], CarrencyRateComposer::class);
        view()->composer(['components.profile.profile-menu', 'profile.repairs'], RepairsHeaderComposer::class);
        view()->composer(['item.spares', 'item.line.item'], ItemAmountStringComposer::class);
        view()->composer(['components.categories', 'components.menu.left-mobile', 'components.menu.left-pc', 'includes.nav', 'components.menu.private', 'components.menu.full-menu', 'components.menu.menu-modal'], LeftMenuComposer::class);
        view()->composer(['components.profile.price-segment'], PriceSegmentComposer::class);
        view()->composer([
            'components.catalogue.headers.parts.opt_price',
            'components.item.opt_price',
            'components.item.opt_price_block',
            'components.catalogue.headers.parts.mr_price',
            'item.line.item',
            'includes.filters_line',
            'catalogue.catalogue',
            'catalogue.search',
            'catalogue.search.item_line',
            'components.item.opt_price',
            'components.item.markup',
            'components.item.mr_price',
            'includes.tables.*',
            'item.index'
        ], CatalogComposer::class);
        view()->composer(['components.catalogue.items','components.catalogue.spare-items', 'components.catalogue.actions.base', 'components.catalogue.actions.catalogue', 'components.item.buy_block', 'components.item.sub_items'], CatalogueComposer::class);
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(CartComposer::class);
        $this->app->singleton(ItemAmountStringComposer::class);
    }
}
