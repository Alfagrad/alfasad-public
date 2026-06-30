<?php

namespace App\Http\Controllers;

use App\Events\SubscribesChanged;
use App\Http\Requests\PriceSegmentRequest;
use App\Http\Requests\PriceSettingsRequest;
use App\Http\Requests\SubscribesRequest;
use Illuminate\Http\Request;
use App\Models\ProfileRepair;
use App\Models\Repair;
use App\Support\Orders\Orderable;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{

    // Учетная запись
    public function index(Request $request)
    {
        $profile = profile(true)->with('partner', 'debts')->first();
        $data['profile'] = $profile;
        $data['debtMobileCanView'] = true;
        return view('profile.index')->with($data);
    }

    public function orders(Orderable $orderable)
    {
        $data['orders'] = $orderable->orders();
        $data['orderPriceView'] = $orderable->orderPriceView();
        $data['orderInfoView'] = $orderable->orderInfoView();

        return view($orderable->view())->with($data);
    }

    public function repairs()
    {
        $partner = Auth::user()->profile->partner;

        if ($partner) {            
            $partnerUuids = $partner->partners()
                ->pluck('uuid')
                ->push($partner->uuid)
                ->push($partner->parent_uuid)
                ->toArray();
    
            $repairs = collect(Repair::whereIn('partner_uuid', $partnerUuids)->get());
            $data['repairs'] = $repairs;
        } else {
            $data['repairs'] = null;
        }
            
        
        return view('profile.repairs')->with($data);
    }

    public function subscribes(Request $request)
    {
        $subscribe = profile()->subscribe;
        $data['subscribe'] = $subscribe;

        return view('profile.subscribes')->with($data);
    }

    public function subscribesSave(SubscribesRequest $request)
    {
        Log::debug('📣 Метод subscribesSave был вызван');

        $profile = profile();
        if (!$profile) {
            abort(403, 'Профиль не найден.');
        }

        $profile->subscribe()->update($request->validated());

        event(new SubscribesChanged($profile));

        return view('profile.subscribes');
    }



    public function repairsRefresh(Request $request)
    {

        $repair_code = intval(trim($request->code));

        $repair = ProfileRepair::where('1c_id', $repair_code)->first();

        if (!$repair) {

            return 'false';
        }

        return view('profile.partials.repairEl', ['repair' => $repair]);
    }

    public function segment(PriceSegmentRequest $request): JsonResponse
    {
        $request->uuid = empty($request->uuid) ? null : $request->uuid;
        profile()->segment_partners()->sync($request->uuid);
        return response()->json(['message' => 'Сегмент успешно выбран']);
    }

    /**
     * Устанавливает настройки прайса
     *
     * @param PriceSettingsRequest $request
     * @return JsonResponse
     */
    public function priceSettings(PriceSettingsRequest $request): JsonResponse
    {
        profile()->price_settings()->updateOrCreate(['profile_id' => profile()->id], $request->validated());
        return response()->json(['message' => 'Настройки сохранены']);
    }
}
