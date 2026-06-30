<?php

use App\Enums\Promo;
use App\Http\Controllers\Api_1c8\EmployeeController;
use App\Http\Controllers\Api_1c8\SaleSyncController;
use App\Http\Controllers\Api_1c8\NomenclatureTypeController;
use App\Http\Controllers\Price\Dealer;
use App\Http\Controllers\Price\DirectLinkExcel;
use App\Http\Controllers\Price\Mile;
use App\Http\Controllers\Price\Patio;
use App\Http\Controllers\Price\Redirector;
use App\Http\Controllers\Price\TwentyOneVek;
use App\Http\Controllers\ReviewsController;
use App\Http\Controllers\ShtampController;
use App\Http\Controllers\Mail\SendProfileInfoController;
use App\Http\Controllers\StatsController;
use App\Services\ExcelProcessorService;
use Illuminate\Support\Facades\Route;

Route::get('404', \App\Http\Controllers\Exceptions\NotFound::class)->name('exceptions.not-found');

Route::group(['prefix' => 'cookie'], function () {
    Route::post('accept', \App\Http\Controllers\CookieConsent\Accept::class)->name('cookie.accept');
    Route::post('reject', \App\Http\Controllers\CookieConsent\Reject::class)->name('cookie.reject');
    Route::get('refresh', \App\Http\Controllers\CookieConsent\Refresh::class)->name('cookie.refresh');
    Route::post('store', \App\Http\Controllers\CookieConsent\Store::class)->name('cookie.store');
    Route::get('stub/{path}', \App\Http\Controllers\CookieConsent\Stub::class)->name('cookie.stub');
});

Route::post('/wished-not-found-submit', [\App\Http\Controllers\Open\WishedNotFound::class, 'store'])->name('wished-not-found-submit.submit');
Route::post('/get-best-selling', [\App\Http\Controllers\Open\GetBestSelling::class, 'store'])->name('get-best-selling.submit');
Route::get('/', \App\Http\Controllers\Open\Index::class)->name('open.index');
Route::get('/employees', [App\Http\Controllers\EmployesController::class, 'open'])->name('open.employes');
Route::get('/brands', \App\Http\Controllers\Open\Brands::class)->name('open.brand');
Route::get('/contacts', \App\Http\Controllers\Open\Contact::class)->name('open.contact');
Route::get('/services', [\App\Http\Controllers\Open\ServiceController::class, 'index'])->name('open.service');
Route::get('/service-documents', [\App\Http\Controllers\Open\ServiceController::class, 'serviceDocs'])->name('open.service.documents');
Route::get('/cookie-documents', [\App\Http\Controllers\CookieController::class, 'index'])->name('cookie.index');
Route::get('/erip-pay', [\App\Http\Controllers\Open\ServiceController::class, 'eripPay'])->name('open.erip');
Route::get('/repair-status', [\App\Http\Controllers\Open\ServiceController::class, 'repairStatus'])->name('repair.status');

Route::get('/vacancy', \App\Http\Controllers\Open\Vacancy::class)->name('open.vacancy');
Route::resource('/providers', App\Http\Controllers\Open\ProvidersController::class)->only('index', 'create', 'store');
Route::resource('/for-dealers', \App\Http\Controllers\Open\Dealer::class)->only('index', 'create', 'store');
Route::post('/for-dealers/get-unical-offer', [\App\Http\Controllers\Open\Dealer::class, 'getUniqueOffer'])->name('for-dealers.get-unique-offer');
Route::resource('/pages/for-dealers', \App\Http\Controllers\Open\Dealer::class)->only('index', 'create', 'store');
Route::get('/nasosy-dealers', [\App\Http\Controllers\Open\Dealer::class, 'indexNasosy'])->name('dealers.nasosy');

Route::post('/login', [\App\Http\Controllers\RegController::class, 'postLogin'])->name('login.post');
Route::get('/login', [\App\Http\Controllers\RegController::class, 'getLogin'])->name('login.get');
Route::post('/remember/restore', [\App\Http\Controllers\RegController::class, 'restore'])->name('remember.restore');
Route::get('/registration', [\App\Http\Controllers\RegController::class, 'registration'])->name('register.index');
Route::post('/registration', [\App\Http\Controllers\RegController::class, 'register'])->name('register.store');

Route::get('/item/{item:id_1c}', \App\Http\Controllers\Item\Index::class)->name('item.index');
Route::get('/item/mini/{item:id_1c}', \App\Http\Controllers\Item\Mini::class)->name('item.mini');

Route::get('/pages/employees', [App\Http\Controllers\EmployesController::class, 'private'])->name('employes.index');

Route::get('/video/{barcode}', App\Http\Controllers\Video\Show::class)->name('video.show');

Route::group(['prefix' => 'search'], function () {
    Route::get('ajax', \App\Http\Controllers\Search\Ajax::class)->name('search.ajax');
    Route::get('page', \App\Http\Controllers\Search\Page::class)->name('search.page');
    Route::get('fast', [\App\Http\Controllers\Search\FastSearch::class, 'index'])->name('search.fast');
    // Маршрут для AJAX поиска
    Route::get('fast/api', [App\Http\Controllers\Search\FastSearch::class, 'search'])->name('search.fast.api');
});

Route::group(['prefix' => 'catalogue'], function () {
    Route::get('/products/{id?}/{lazyOffset?}', [\App\Http\Controllers\Catalogue\CatalogController::class, 'index'] )->name('catalogue.products');
    Route::get('/get-products/{id?}/{lazyOffset?}', [\App\Http\Controllers\Catalogue\CatalogController::class, 'getItemsByAjaxRequest'] )->name('catalogue.get-products');
    Route::get('/spare-parts/{lazyOffset?}/{id?}', [\App\Http\Controllers\Catalogue\Index::class, 'spareParts'] )->name('catalogue.spare-parts');
    Route::get('/spare-parts-schemes', [\App\Http\Controllers\Catalogue\Index::class, 'sparePartsSchemes'] )->name('catalogue.spare-parts-schemes');
    Route::get('/{id?}/{lazyOffset?}', \App\Http\Controllers\Catalogue\Index::class)->name('catalogue.index')->where('id', '[0-9]+')->where('lazyOffset', '[0-9]+');

    foreach (Promo::cases() as $promo) {
        Route::get('{' . $promo->value . '}/{lazyOffset?}/{id?}', \App\Http\Controllers\Catalogue\Index::class)->name($promo->route())->where('id', '[0-9]+')->where('lazyOffset', '[0-9]+');
    }
});

Route::group(['middleware' => ['check.role']], function () {
    Route::get('/home', [\App\Http\Controllers\HomeController::class, 'index'])->name('home.index');
    Route::resource('news', \App\Http\Controllers\NewsController::class)->parameters(['news' => 'news:alias'])->only(['index', 'show']);
    Route::resource('reviews', ReviewsController::class)->only(['index', 'show']);
    Route::post('/email/manager', \App\Http\Controllers\FeedbackController::class)->name('email.feedback');

    Route::get('/pages/repair-status', [\App\Http\Controllers\Open\ServiceController::class, 'repairStatus'])->name('pages.repair.status');
    Route::post('/profile/info', [SendProfileInfoController::class, 'trackProfile'])->name('profile.info');

    Route::group(['prefix' => 'cart'], function () {
        Route::get('', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
        Route::get('/service', [\App\Http\Controllers\CartController::class, 'service'])->name('cart.service');
        Route::post('/add-cart', [\App\Http\Controllers\CartController::class, 'addCart'])->name('cart.store');
        Route::post('/delete-cart', [\App\Http\Controllers\CartController::class, 'deleteCart'])->name('cart.delete');
        Route::get('/service/toggle', [\App\Http\Controllers\CartController::class, 'toggleService'])->name('cart.service.toggle');
        Route::post('/delete-selected', [\App\Http\Controllers\CartController::class, 'deleteSelected'])->name('cart.delete-selected');
        Route::post('/select', [\App\Http\Controllers\CartController::class, 'select'])->name('cart.select');
        Route::post('/copy-selected', [\App\Http\Controllers\CartController::class, 'copySelected'])->name('cart.copy-selected');
        Route::post('/move-selected', [\App\Http\Controllers\CartController::class, 'moveSelected'])->name('cart.move-selected');
        Route::post('/swap', [\App\Http\Controllers\CartController::class, 'swap'])->name('cart.swap');
        Route::post('/order', [\App\Http\Controllers\CartController::class, 'order'])->name('cart.order');
        Route::get('/item-search', [\App\Http\Controllers\CartController::class, 'itemSearch'])->name('cart.item-search');
    });

    Route::group(['prefix' => 'price'], function () {
        Route::get('index', \App\Http\Controllers\Price\Index::class)->name('price.index');
        Route::post('download', \App\Http\Controllers\Price\Download::class)->name('price.download');
        Route::post('download/promo', [\App\Http\Controllers\Price\Download::class, 'generatePricePromo'])->name('pricePromo.download');
    });
    Route::group(['prefix' => 'profile'], function () {
        Route::get('/index', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
        Route::get('/orders', [\App\Http\Controllers\ProfileController::class, 'orders'])->name('profile.orders');
        Route::get('/repairs', [\App\Http\Controllers\ProfileController::class, 'repairs'])->name('profile.repairs');
        Route::get('/subscribes', [\App\Http\Controllers\ProfileController::class, 'subscribes'])->name('profile.subscribes');
        Route::post('/subscribes/save', [\App\Http\Controllers\ProfileController::class, 'subscribesSave'])->name('profileSubscribesSave');
        Route::post('/segment', [\App\Http\Controllers\ProfileController::class, 'segment'])->name('profile.segment');
        Route::post('/price-settings', [\App\Http\Controllers\ProfileController::class, 'priceSettings'])->name('profile.price-settings');
        Route::get('/return', [\App\Http\Controllers\ReturnSaleProductController::class, 'index'])->name('profile.return');
        Route::get('/return-for-client', [\App\Http\Controllers\ReturnSaleProductController::class, 'makeReturn'])->name('profile.return-for-client');
        Route::get('/admit-return', [\App\Http\Controllers\ReturnSaleProductController::class, 'admitReturn'])->name('profile.admit-return');
    });

    Route::controller(\App\Http\Controllers\PricetagController::class)->group(function () {
        Route::group(['prefix' => 'pricetag'], function () {
            Route::get('/create/{item:id_1c}', 'create')->name('pricetag.create');
            Route::post('/download/{item:id_1c}', 'download')->name('pricetag.download');
        });
    });

    Route::get('/refresh/view/{view}', [\App\Http\Controllers\RefreshController::class, 'view'])->name('refresh.view');
});

Route::get('/get-retail-yml', [\App\Http\Controllers\Price\Download::class, 'getRetailYMLPrice'])->name('yml.retail');

Route::group(['prefix' => 'service'], function () {
    Route::controller(\App\Http\Controllers\ServiceController::class)->group(function () {
        Route::post('/make-conclusion', 'makeConclusion')->name('conclusion.make');
        Route::post('/conclusion/save', 'saveConclusion')->name('conclusion.save');
        Route::post('/edit-conclusion', 'editConclusion')->name('conclusion.edit');
        Route::post('/conclusion/update', 'updateConclusion')->name('conclusion.update');
        Route::post('/download-conclusion', 'downloadConclusion')->name('conclusion.download');
        Route::post('/make-act', 'makeAct')->name('act.make');
        Route::post('/act/save', 'saveAct')->name('act.save');
        Route::post('/edit-act', 'editAct')->name('act.edit');
        Route::post('/act/update', 'updateAct')->name('act.update');
        Route::post('/download-act', 'downloadAct')->name('act.download');
    });
});

Route::get('/pages/contacts', [\App\Http\Controllers\PagesController::class, 'contacts'])->name('pages.contacts');
Route::get('/pages/{alias}', [\App\Http\Controllers\PagesController::class, 'show'])->name('pages.show');

Route::get('/logout', [\App\Http\Controllers\RegController::class, 'logout'])->name('logout');

Route::group(['prefix' => 'api/v2'], function () {

    Route::any('/proxy/a1', [\App\Http\Controllers\Api_1c8\ProxyController::class, 'forward']);

    Route::get('/orders/{profile_id}/{ordersCount?}', [\App\Http\Controllers\Api_1c8\ProfileController::class, 'profileOrders']);
    Route::get('/profile-returns/{profile_id?}/{returnsCount?}', [\App\Http\Controllers\Api_1c8\ProfileController::class, 'getProfileReturns']);
    Route::get('/profile-debts/{profile_id?}', [\App\Http\Controllers\Api_1c8\ProfileController::class, 'getProfileDebts']);
    Route::get('/profile-realization/{profile_id?}', [\App\Http\Controllers\Api_1c8\ProfileController::class, 'getProfileRealization']);
    Route::get('/profile-manager-contact/{profile_id?}', [\App\Http\Controllers\Api_1c8\ProfileController::class, 'getProfileManagerContact']);
    Route::get('/profile-repairs/{profile_id?}', [\App\Http\Controllers\Api_1c8\ProfileController::class, 'getProfileRepairs']);

    Route::group(['middleware' => ['check.ut_auth']], function () {
        Route::controller(\App\Http\Controllers\Api_1c8\CustomerController::class)->group(function () {
            Route::group(['prefix' => '/customers', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('/createorupdate', 'postCreateOrUpdate');
            });
        });

        Route::controller(\App\Http\Controllers\Api_1c8\PriceTypeController::class)->group(function () {
            Route::group(['prefix' => '/type_prices', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('/createorupdate', 'createOrUpdate');
            });
        });

        Route::controller(\App\Http\Controllers\Api_1c8\AnalogueController::class)->group(function () {
            Route::group(['prefix' => '/analogs', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('/createorupdate', 'createOrUpdate');
            });
            Route::post('/sync/analogs', 'sync')->middleware('ut.xml_to_array:analog');
        });

        Route::controller(\App\Http\Controllers\Api_1c8\ReceiptController::class)->group(function () {
            Route::group(['prefix' => '/receipts', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('/createorupdate', 'createOrUpdate');
            });
        });

        Route::controller(\App\Http\Controllers\Api_1c8\ItemController::class)->group(function () {
            Route::group(['prefix' => 'product'], function () {
                Route::group(['middleware' => ['ut.xml_to_array']], function () {
                    Route::post('price', 'postAddPrice');
                });
                Route::group(['middleware' => ['ut.xml_to_array:' . urlencode('products.product')]], function () {
                    Route::post('amount', 'postAddCount');
                });
                Route::post('delete', 'postDelete')->middleware('ut.xml_to_array');
            });
            Route::group(['prefix' => 'sync'], function () {
                Route::post('amount', 'syncCount');
                Route::post('price', 'syncPrice');
                Route::post('products', 'syncItems')->middleware('ut.xml_to_array:product');
            });
        });

        Route::controller(\App\Http\Controllers\Api_1c8\BrandController::class)->group(function () {
            Route::group(['prefix' => '/brands', 'middleware' => ['ut.xml_to_array:' . urlencode('partners.partner')]], function () {
                Route::post('/delete', 'delete');
            });
        });

        Route::controller(\App\Http\Controllers\Api_1c8\CharacteristicController::class)->group(function () {
            Route::group(['prefix' => '/characteristics', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('/delete', 'delete');
            });
        });

        Route::controller(\App\Http\Controllers\Api_1c8\DebtController::class)->group(function () {
            Route::group(['prefix' => '/debt', 'middleware' => ['ut.xml_to_array:' . urlencode('partners.partner')]], function () {
                Route::post('/createorupdate', 'postCreateOrUpdate');
            });
            Route::group(['prefix' => '/sync'], function () {
                Route::post('/debts', 'truncate');
            });
        });

        Route::controller(SaleSyncController::class)->group(function () {
            Route::group(['prefix' => '/sync', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('/sales', 'postCreateOrUpdate');
            });
        });

        Route::controller(NomenclatureTypeController::class)->group(function () {
            Route::group(['prefix' => '/sync', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('/nomenclature-types', 'postCreateOrUpdate');
            });
        });

        Route::controller(\App\Http\Controllers\Api_1c8\ProfileController::class)->group(function () {
            Route::group(['prefix' => '/profiles', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('/sale', 'postCreateOrUpdateSale');
            });
        });

        Route::controller(EmployeeController::class)->group(function () {
            Route::group(['prefix' => 'employee', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('createorupdate', 'createEmployees');
                Route::post('delete', 'postDelete');
            });
            Route::group(['prefix' => 'sync'], function () {
                Route::post('employees', 'syncEmployees');
            });
        });

        Route::controller(\App\Http\Controllers\Api_1c8\PartnerController::class)->group(function () {
            Route::group(['prefix' => 'partners', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('delete', 'postDelete');
                Route::post('createorupdate', 'postCreateOrUpdate');
            });
            Route::group(['prefix' => '/sync'], function () {
                Route::post('partners', 'Api_1c8\PartnerController@syncPartners');
            });
        });

        Route::controller(\App\Http\Controllers\Api_1c8\FilesController::class)->group(function () {
            Route::group(['prefix' => 'files', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('upload', 'upload');
            });
        });

        Route::controller(\App\Http\Controllers\Api_1c8\DiscountController::class)->group(function () {
            Route::group(['prefix' => '/discounts', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('/agreements', 'agreements');
                Route::post('/createorupdate', 'createOrUpdate');
                Route::post('/delete', 'delete');
                Route::post('/products', 'products');
            });
        });

        Route::controller(\App\Http\Controllers\Api_1c8\SegmentNomenclatureController::class)->group(function () {
            Route::group(['prefix' => 'segment_nomenclature', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('createorupdate', 'createOrUpdate');
            });
        });


        Route::controller(\App\Http\Controllers\Api_1c8\SegmentPartnersController::class)->group(function () {
            Route::group(['prefix' => 'segment_partners', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('createorupdate', 'createOrUpdate');
            });
        });

        Route::controller(\App\Http\Controllers\Api_1c8\PriceGroupsController::class)->group(function () {
            Route::group(['prefix' => 'price_groups', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('createorupdate', 'createOrUpdate');
                Route::post('delete', 'delete');
            });
        });

        Route::controller(\App\Http\Controllers\Api_1c8\RepairController::class)->group(function () {
            Route::group(['prefix' => 'repairs', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('createorupdate', 'createOrUpdate');
            });
        });

        Route::post('/currency', \App\Http\Controllers\Api_1c8\CurrencyController::class)->middleware('ut.xml_to_array');

        Route::post('/sync/files', 'Api_1c8\FilesController@syncFiles')->middleware('ut.xml_to_array');

        Route::post('/category/createorupdate', 'Api_1c8\CategoryController@postCreateOrUpdate');
        Route::post('/category/delete', 'Api_1c8\CategoryController@postDelete');
        Route::post('/product/createorupdate', 'Api_1c8\ItemController@postCreateOrUpdate')->middleware('ut.xml_to_array');

        Route::post('/brands/createorupdate', 'Api_1c8\BrandController@postCreateOrUpdate');
        Route::post('/characteristics/createorupdate', 'Api_1c8\CharacteristicController@postCreateOrUpdate')->middleware('ut.xml_to_array');
        Route::post('/scheme/createorupdate', 'Api_1c8\SparePartController@postSchemeCreateOrUpdate')->middleware('ut.xml_to_array');
        Route::post('/users/delete', 'Api_1c8\UserController@deleteUser');
        Route::post('/users/createorupdate', 'Api_1c8\UserController@postUserUpdate');
        Route::post('/users/blocked', 'Api_1c8\UserController@blockUser');
        Route::post('/agreement/createorupdate', 'Api_1c8\AgreementController@postCreateOrUpdate');
        Route::post('/agreement/delete', 'Api_1c8\AgreementController@deleteAgreement');

        // синхронизация
        Route::post('/sync/delete', 'Api_1c8\CategoryController@deleteItems');
        Route::post('/sync/categories', 'Api_1c8\CategoryController@syncCategories');
        Route::post('/sync/brands', 'Api_1c8\BrandController@firstUpload');
        Route::post('/sync/characteristics', 'Api_1c8\CharacteristicController@firstUpload')->middleware('ut.xml_to_array:characteristic');
        Route::post('/sync/schemes', 'Api_1c8\SparePartController@schemesFirstUpload')->middleware('ut.xml_to_array:scheme');

        Route::post('/sync/users', 'Api_1c8\UserController@syncContragents');

        // новое
        Route::post('/sync/discounts', 'Api_1c8\DiscountController@syncDiscounts');

        Route::controller(\App\Http\Controllers\Api_1c8\ServiceOrderController::class)->group(function () {
            Route::group(['prefix' => '/service', 'middleware' => ['ut.xml_to_array']], function () {
                Route::post('act/createorupdate', 'actCreateOrUpdate');
                Route::post('conclusion/createorupdate', 'conclusionCreateOrUpdate');
            });
        });
    });
});

Route::get('6622logs6622', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index']);

Route::get('/shops', Dealer::class);
Route::get('/shopsvec', TwentyOneVek::class);
Route::get('/shops-evroopt', 'GoogleSheetController@evroopt');
Route::get('/img-first-resize', 'ImageResizeController@first'); // только для первого использования!
Route::get('/img-resize', 'ImageResizeController@index');

Route::group(['prefix' => '/price'], function () {
    Route::get('patio', Patio::class);
    Route::get('mile', Mile::class);
    Route::get('/redirector/{login_token?}', Redirector::class)->whereUuid('login_token')->middleware('throttle:30,1')->name('price.redirector');
    Route::get('/{user:login_token?}', DirectLinkExcel::class)->whereUuid('login_token')->middleware('throttle:30,1')->name('price.direct');
});
Route::group(['prefix' => 'direct', 'middleware' => ['check.price_token']], function () {
    Route::get('price', DirectLinkExcel::class)->name('direct.price');
    Route::get('price_z', DirectLinkExcel::class)->name('direct.price.zoomas');
});

Route::get('/shtamp', [ShtampController::class, 'index'])->name('shtamp.index');

Route::get('/site-map', App\Http\Controllers\SiteMap\Index::class)->name('site-map');

Route::get('/update-google-sheet', function (ExcelProcessorService $service) {
    // Идентификатор Google Таблицы
    $spreadsheetId = '1qEtB3ZAwLkCFojmxZjwB1wbNJq32YzFJUWUSkTjENEw';  // Замените на ваш реальный ID Google Таблицы

    // Вызов метода сервиса для обновления Google Таблицы
    $result = $service->processGoogleSheet($spreadsheetId);

    // Возвращаем результат
    return response()->json([
        'message' => $result
    ]);
});

Route::controller(StatsController::class)
    ->middleware('check.employee')
    ->group(function () {
        Route::get('stats', 'index')->name('stats.index');
        Route::post('stats', 'getData')->name('stats.getData');
    });

Route::get('/{alias}', [\App\Http\Controllers\PagesController::class, 'show'])->name('pages.menu');

Route::get('/get-repair-status/{service_id}', 'ServicePageController@getServiceRepairStatus');

Route::post('/get-repair', 'ServicePageController@ajaxGetRepair');
