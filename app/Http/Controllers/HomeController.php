<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Catalogue\Queries\Receipts;
use App\Models\Arrival;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Feedback;
use App\Models\Item;
use App\Models\News;
use App\Models\Profile;
use App\Models\Receipt;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public $user;

    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function index(Request $request, Item $item)
    {
        if (profile()->isService()) {
            return redirect()->route('catalogue.index');
        }

        $new_items_count = $item->whereAttribute('is_new_item')->availableAmount()->get(['id']);

        $data['news'] = News::where([['is_active', 1], ['for_opt', 1]])->orderBy('created_at', 'DESC')->get();

        $data['receipts'] = app(Receipts::class)
            ->itemsQuery()
            ->select('receipt_date', 'categories.id_1c as category_id_1c', 'categories.name as category_name')
            ->join('item_receipt', 'items.uuid', '=', 'item_receipt.item_uuid')
            ->join('receipts', 'item_receipt.receipt_uuid', '=', 'receipts.uuid')
            ->orderBy('receipt_date', 'DESC')
            ->product()
            ->distinct()
            ->get()
            ->unique('category_id_1c');

        $data['reviewItems'] = Review::where('is_active', 1)->orderBy('created_at', 'DESC')->get();
        $data['blockActions'] = collect([]);
        $data['blockNews'] = News::where([['is_active', 1], ['for_opt', 1], ['is_show_main', 1]])->orderBy('created_at', 'DESC')->take(10)->get();
        $data['new_items_count'] = $new_items_count->count();

        return view('home', $data);
    }


    public function emailFeedback(Request $request)
    {

        logger()->info(Carbon::parse('now') . 'Отправка письма :');

        dd($request->all());

        $profile = $request->user()->profile()->with('contact')->first();

        $attachName = '';
        $attachFile = '';
        if ($request->hasFile('attach')) {
            $attach = $request->file('attach');
            $attachName = $profile->id . '_' . time() . '.' . $attach->extension();
            $attachFile = $attach->move(public_path('attach'), $attachName);
        }

        $feedback = [
            'profile_id' => $profile->id,
            'client_name' => $profile->name,
            'company_name' => $profile->company_name,
            'email' => $profile->email,
            'attach' => $attachName,
            'is_confidential' => $request->get('is_confidential', 0),
            'comment' => $request->get('comment', 0),
            'feedback_type' => $request->get('feedback_type', 0),
        ];
        Feedback::create($feedback);
        if (isset($profile->contact)) {
            $feedback['contacts'] = $profile->contact;
        }

        if (!$profile->manager_email) {
            $profile->manager_email = setting('email_to_other');
        }

        // выделяю только первый емайл
        $email_to = trim(explode(';', $profile->manager_email)[0]);


        if ($request->get('feedback_type') == config('constants.emailTo.manager')) {
            $email_headers['subject'] = 'Обратная связь';
            $email_headers['email_to'] = $email_to; //$user->email;
        } elseif ($request->get('feedback_type') == config('constants.emailTo.head')) {
            $email_headers['subject'] = 'Жалоба директору';
            $email_headers['email_to'] = setting('email_to_head'); //$user->email;
        } elseif ($request->get('feedback_type') == config('constants.emailTo.claim')) {
            $email_headers['subject'] = 'Жалоба на демпинг';
            $email_headers['email_to'] = $email_to; //$user->email;
            if ($request->has('id_1c')) {
                $item = Item::where('1c_id', $request->get('id_1c'))->first();
                $feedback['item_id'] = $item->code;
                $feedback['item_name'] = $item->name;
            }
        } elseif ($request->get('feedback_type') == config('constants.emailTo.discount')) {
            $email_headers['subject'] = 'Хочу дешевле';
            $email_headers['email_to'] = $email_to; //$user->email;
            if ($request->has('id_1c')) {
                $item = Item::where('id', $request->get('id_1c'))->first();
                $feedback['item_id'] = $item->code;
                $feedback['item_name'] = $item->name;
            }
        }

        $email_headers['email_from'] = setting('email_from');
        $email_headers['headers_from'] = 'Alfastok';

        \Log::info(Carbon::parse('now') . 'Feedback : ' . print_r($feedback, true));
        \Log::info(Carbon::parse('now') . 'Header : ' . print_r($email_headers, true));

        \Mail::send('emails.feedback', ['feedback' => $feedback], function ($message) use ($email_headers, $attachFile) {
            $message->from($email_headers['email_from'], $email_headers['headers_from']);
            $message->to($email_headers['email_to'])->subject($email_headers['subject']);
            if ($attachFile) {
                $message->attach($attachFile->getPathname());
            }
        });

        if ($request->get('feedback_type') == config('constants.emailTo.claim')) {
            return redirect()->back();
        }

        return redirect('/pages/thanks_message');
    }


    public function search(Request $request)
    {
        $data = $this->getUserData($request);
        $profile = $request->user()->profile()->first();
        $searchKeyword = $request->search_keywords;

        if ($request->type == 'spares') {
            $type = 1;
            $take = 0;
        }

        if ($request->type == 'products') {
            $type = 0;
            $take = 12;
        }

        // Обрезаем массив
        // ищем в цикле

        $searchKeywords = explode(' ', $searchKeyword);

        // узнаем является ли сервисным центром
        $client_type = intval($data['generalProfile']['is_service']); // если сервисный, то 1
        // если севисный центр
        if ($client_type == 1) {
            $categories = Category::where('id', '>', 0);
            $items = Item::with('images')->where('id', '>', 0);
        } else {
            // если нет
            $categories = Category::where('1c_id', '!=', 20070)->where('parent_id_1c', '!=', 20070); // исключаем услуги
            $items = Item::with('images')->where([['is_component', '!=', 2], ['in_archive', 0]]); // исключаем услуги и архивные
        }

        $archive = Item::with('images')->where([['is_component', 0], ['in_archive', 1]]);

        if ($type == 0) {
            $items = $items->where([['category_id_1c', '>', 0]]);
        } elseif ($type == 1) {
            $items = $items->where([['is_component', '=', 1]]);
        }

        // $items_yes_low_cost = Item::where('category_id_1c','=','3149')->take(12)->get();

        //$cnt = 0;

        foreach ($searchKeywords as $keyword) {
            $categories->where('name', 'like', '%' . $keyword . '%');
            $items->where('name', 'like', '%' . $keyword . '%');
            $archive->where('name', 'like', '%' . $keyword . '%');
        }

        $items_yes = clone $items;
        $items_no = clone $items;
        $items_yes_low_cost = clone $items;
        $itemCode = clone $items;

        if (count($searchKeywords) == 1) {

            // поиск по коду товара
            $itemCode = $itemCode->OrWhere('1c_id',  $keyword)->first();
            if ($itemCode != null && $itemCode->{'1c_id'} == $keyword) {
                $findByCode = $itemCode;
            } else {
                $findByCode = [];
            }

            // поиск по артикулу
            $item_article = Item::where('vendor_code', 'like', '%' . $keyword . '%');
            $item_article_count = $item_article->get()->count();
            $item_article = $item_article->take(3)->get();

            $item_barcode = Item::where('barcode', 'like', '%' . $keyword . '%');
            $item_barcode_count = $item_barcode->get()->count();
            $item_barcode = $item_barcode->take(3)->get();
        } else {

            $findByCode = [];
            $item_article = [];
            $item_barcode = [];
            $item_article_count = 0;
            $item_barcode_count = 0;
        }

        $itemCount = $items->count();

        $items_yes->where('count', '>', 0)->where('category_id_1c', '<>',  3149);
        $items_yes_count = $items_yes->get()->count();

        $items_no->where('count', '<=', 0);
        $items_no_count = $items_no->get()->count();

        $items_yes_low_cost = $items_yes_low_cost->where([['category_id_1c', '3149'], ['count', '>', 0]]);
        $items_yes_low_cost_count = $items_yes_low_cost->count();
        $items_yes_low_cost = $items_yes_low_cost->take(12)->get();

        $archive_count = $archive->get()->count();

        $categories = $categories->take($take)->get();


        // dd($items->get());
        if ($type == 0) {
            $itemCount += $archive->count();
        }

        $items = $items->take(20)->get();
        $archive = $archive->take(6)->get();
        $items_yes = $items_yes->take(12)->get();

        if ($items_yes->count() < 12) {
            $take = 12 - $items_yes->count();
            if ($take < 0)
                $take = 0;
        } else {
            $take = 0;
        }
        $items_no = $items_no->take($take)->get();

        $idToCart = Cart::where('profile_id', $profile->id)->pluck('count', 'item_1c_id');

        // наценка/скидка markup. Учитывается в отображении цен на сайте
        $markup = $data['generalProfile']->markup;

        // метка для сервисного центра
        $is_service = intval($profile->is_service);

        if (
            $categories->count() or
            $items->count() or
            $archive->count() or
            $findByCode != [] or
            $item_article != [] or
            $item_barcode != []
        ) {
            return view(
                'search',
                [
                    'categories' => $categories,
                    'items_yes' => $items_yes->sortByDesc('price_bel'),
                    'items_yes_count' => $items_yes_count,
                    'itemCode' => $findByCode,
                    'itemArticle' => $item_article,
                    'item_article_count' => $item_article_count,
                    'itemBarcode' => $item_barcode,
                    'item_barcode_count' => $item_barcode_count,
                    'items_no' => $items_no->sortByDesc('price_bel'),
                    'items_no_count' => $items_no_count,
                    'archive' => $archive->sortByDesc('price_bel'),
                    'archive_count' => $archive_count,
                    'items_yes_low_cost' => $items_yes_low_cost->sortByDesc('price_bel'),
                    'items_yes_low_cost_count' => $items_yes_low_cost_count,
                    'idToCart' => $idToCart,
                    'searchKeywords' => $searchKeywords,
                    'itemCount' => $itemCount,
                    'searchKeyword' => $searchKeyword,
                    'type' => $request->type,
                    'data_markup' => $markup,
                    'is_service' => $is_service,
                ]
            );
        } else {
            return 'false';
        }
    }


    public function getDiscount(Request $request)
    {
        $profile = $request->user()->profile()->first();

        $item = Item::where('id', $request->item_id)->first();

        if (!$profile->manager_email) {
            $profile->manager_email = setting('email_to_other');
        }

        $email_headers['subject'] = 'Хочу дешевле';
        $email_headers['email_to'] = $profile->manager_email; //$user->email;

        $email_headers['email_from'] = setting('email_from');
        $email_headers['headers_from'] = 'Alfastok';

        \Mail::send('emails.getDiscount', ['item' => $item, 'profile' => $profile], function ($message) use ($email_headers) {
            $message->from($email_headers['email_from'], $email_headers['headers_from']);
            $message->to($email_headers['email_to'])->subject($email_headers['subject']);
        });

        return 'true';
    }


    public function updatePassword(Request $request)
    {

        $user = $request->user();
        $user->password = bcrypt($request->password);
        $user->save();
        return 'true';
    }

    public function testMailChimp()
    {
        $mailChimp = \App::make('\App\Helpers\MailChimpAlfa');

        dd($mailChimp->deleteSubscriber($list = '6f836bc284', $email = 'develop@zmitroc.by', $name = 'Тестовая компания'));
    }


    /**
     * @description SERVICE Прописывает всем пользователям новый токен для входа по ссылке.
     */
    public function generateLoginToken()
    {
        $users = User::all();
        foreach ($users as $user) {
            $user->login_token = str_slug(str_random(25));
            $user->save();
        }
    }


    /**
     * @description SERVICE Прописывает всем пользователям новый токен для входа по ссылке.
     */
    public function generateDirectToken()
    {
        $profiles = Profile::all();
        foreach ($profiles as $profile) {
            $profile->direct_token = str_slug(str_random(25));
            $profile->save();
        }
    }


    public function enterFromUser()
    {
        \Auth::loginUsingId(22); //40
        return redirect('/');
    }
}
