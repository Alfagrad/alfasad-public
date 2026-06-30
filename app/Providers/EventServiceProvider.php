<?php

namespace App\Providers;

use App\Events\DealersNasosyCreated;
use App\Events\FeedbackEvent;
use App\Events\GetBestSellingRequest;
use App\Events\GetUniqueOfferRequest;
use App\Events\OrderCreated;
use App\Events\PasswordRestoredEvent;
use App\Events\DealersCreated;
use App\Events\ProviderCreated;
use App\Events\SubscribesChanged;
use App\Events\UserCheckedByManager;
use App\Events\UserCreated;
use App\Events\ReturnItemsProcessed;
use App\Events\WishedNotFoundCreated;
use App\Listeners\DealersCreatedListener;
use App\Listeners\DealersNasosyCreatedListener;
use App\Listeners\FeedbackEmailListener;
use App\Listeners\GetUniqueOfferRequestListener;
use App\Listeners\GetBestSellingListener;
use App\Listeners\OrderCreatedEmailToManager;
use App\Listeners\OrderCreatedEmailToUser;
use App\Listeners\OrderCreatedToUT;
use App\Listeners\PasswordRestoredEmailListener;
use App\Listeners\ProviderCreatedListener;
use App\Listeners\ReternItemsToUT;
use App\Listeners\SendDealerEmail;
use App\Listeners\SubscribesChangedToUT;
use App\Listeners\UserCheckedByManagerMail;
use App\Listeners\UserCheckedByManagerSms;
use App\Listeners\UserCreatedToBitrix;
use App\Listeners\UserCreatedToUt;
use App\Listeners\WishedNotFoundListener;
use App\Models\Agreement;
use App\Models\Cart;
use App\Models\Feedback;
use App\Models\Item;
use App\Models\Order;
use App\Models\Profile;
use App\Models\User;
use App\Observers\AgreementObserver;
use App\Observers\CartObserver;
use App\Observers\FeedbackObserver;
use App\Observers\ItemObserver;
use App\Observers\OrderObserver;
use App\Observers\ProfileObserver;
use App\Observers\UserObserver;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        FeedbackEvent::class => [FeedbackEmailListener::class],
        OrderCreated::class => [
            OrderCreatedToUT::class,
            // OrderCreatedEmailToManager::class,
            // OrderCreatedEmailToUser::class
        ],
        ReturnItemsProcessed::class => [ReternItemsToUT::class],
        PasswordRestoredEvent::class => [PasswordRestoredEmailListener::class],
        ProviderCreated::class => [ProviderCreatedListener::class],
        SubscribesChanged::class => [SubscribesChangedToUT::class],
        UserCheckedByManager::class => [UserCheckedByManagerMail::class, UserCheckedByManagerSms::class],
        UserCreated::class => [UserCreatedToUt::class, UserCreatedToBitrix::class],
        DealersCreated::class => [DealersCreatedListener::class],
        WishedNotFoundCreated::class => [WishedNotFoundListener::class],
        GetBestSellingRequest::class => [GetBestSellingListener::class],
        GetUniqueOfferRequest::class => [GetUniqueOfferRequestListener::class],
    ];

    protected $observers = [
        Agreement::class => [AgreementObserver::class],
        Cart::class => [CartObserver::class],
        Feedback::class => [FeedbackObserver::class],
        Item::class => [ItemObserver::class],
        Order::class => [OrderObserver::class],
        Profile::class => [ProfileObserver::class],
        User::class => [UserObserver::class],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        //
    }
}
