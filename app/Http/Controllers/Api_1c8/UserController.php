<?php

namespace App\Http\Controllers\Api_1c8;

use Illuminate\Http\Request;
use App\Helpers\XMLHelper;
use App\Jobs\UserCheckedByManager;
use App\Jobs\UserRegisterDeclinedJob;
use App\Models\Adaptors\ModelFillAdaptor;
use App\Models\Adaptors\ProfileAdaptor;
use App\Models\Adaptors\ProfileSubscribeAdaptor;
use App\Models\Partner;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Profile;
use App\Models\ProfileDebt;
use App\Models\ProfileSubscribe;
use App\Services\Unisender;

class UserController extends BaseController
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    // создание или обновление Юзера *******************************************
    public function postUserUpdate(XMLHelper $XMLHelper, Request $request, Profile $profileModel, ProfileSubscribe $profileSubscribeModel, User $userModel)
    {
        $xml = $XMLHelper->get_xml($request, true);

        [$upsertProfiles, $upsertSubscribes, $dbProfiles] = $this->prepare(['user' => [$xml]]);

        try {
            $profile = $profileModel->updateOrCreate(['user_id' => (string)$upsertProfiles[0]['user_id']], $upsertProfiles[0]);
            $profile->subscribe()->updateOrCreate(['profile_id' => $profile->id], $upsertSubscribes[0]);
            if (!$dbProfiles->get($upsertProfiles[0]['email'])->conditions->is_checked) {
                UserCheckedByManager::dispatch($profile->phone_mob ?? '', $profile->email);
            }
        } catch (\Exception $e) {
            logger(sprintf('%d - %s', $e->getCode(), $e->getMessage()));
        }

        return response("Юзер {$xml['user']} обновлен успешно!");
    }

    // создание или обновление Сотрудника *******************************************
    public function postManagerCreateOrUpdate(XMLHelper $XMLHelper, Request $request)
    {
        logger('postManagerCreateOrUpdate');
        return response("Ошибка! Юзера  НЕ существует!");
    }

    // удаление Юзера ************************************************
    public function deleteUser(XMLHelper $XMLHelper, Request $request)
    {
        $xml = $XMLHelper->get_xml($request, true);

        $user = User::where('email', $xml['user'])->with('profile')->first();

        if (!$user || !$user->profile || !$user->profile->exists) {
            return response("Ошибка. Юзер {$xml['user']} НЕ существует!");
        }

        // если новая регистрация
        if ($user->profile->is_checked == 0) {

            $user->delete();

            UserRegisterDeclinedJob::dispatch($xml['user']);

            // todo !!! ЕЩЕ УДАЛИТЬ ИЗ MailChimp

            return response("Юзер {$xml['user']} удален успешно!");
        }

        app(Unisender::class)->exclude($user->profile);

        DB::transaction(function () use ($user) {
            try {
                $user->profile()->setDeleted();
                $user->profile->subscribe()->delete();
            } catch (\Exception $e) {
                logger($e->getMessage());
                return response($e->getMessage(), 500);
            }
        });

        return response("Юзер {$xml['user']} помечен как удаленный!");
    }

    // блокировка юзера *************************************************
    public function blockUser(XMLHelper $XMLHelper, Request $request, Profile $profileModel)
    {
        $xml = $XMLHelper->get_xml($request, true);

        $user = User::where('email', $xml['user'])->first();
        if (!$user) {
            return response("Ошибка. Юзер {$xml['user']} НЕ существует!", 404);
        }

        if (!$user->profile) {
            return response("Ошибка. Профиль Юзера {$xml['user']} НЕ существует", 404);
        }

        app(Unisender::class)->exclude($user->profile);

        DB::transaction(function () use ($user) {
            $user->profile()->block();
            $user->profile->subscribe()->delete();
        });

        return response("Юзер {$xml['user']} заблокирован успешно!", 200);
    }

    // синхронизация КонтактныхЛиц-Контрагентов  *******************************************
    public function syncContragents(XMLHelper $XMLHelper, Request $request, User $userModel)
    {

        $xml = $XMLHelper->get_xml($request, true);

        [$upsertProfiles, $upsertSubscribes, $dbProfiles] = $this->prepare($xml);

        $chunks = array_chunk($upsertProfiles, 1);
        foreach ($chunks as $chunk) {
            try {
                Profile::upsert($chunk, ['user_id']);
            } catch (\Exception $e) {
                logger($e->getMessage());
            }
        }

        $userModel->profile()->getRelated()->subscribe()->upsert($upsertSubscribes, ['profile_id']);

        $usersToBlock = $userModel->whereIn('email', array_column($upsertProfiles, 'email'))->pluck('id')->all();

        return response("Профили обновлены успешно!", 200);

        //todo
        // !!! РАЗОБРАТЬСЯ С MAILCHIMP !!!
        // // добавление рассылок в MailChimp в очереди
        // dispatch(new MailChimpJob($email, $name));
    }

    private function prepare(array $xmlProfiles): array
    {
        $partners = Partner::pluck('uuid')->all();

        $xmlProfiles = arrayHelper($xmlProfiles)
            ->dataGet('user', [])
            ->wrapIfSingle()
            ->filter(fn(array $profile): bool => empty($profile['partner']) || in_array($profile['partner'], $partners))
            ->keyBy('user')
            ->changeKeyCase()
            ->all();

        $dbProfiles = User::whereIn('email', array_keys($xmlProfiles))
            ->with('profile')
            ->get()
            ->map(fn(User $user): Profile => $user->profile ?? new Profile)
            ->keyBy('email');

        $upsertProfiles = [];
        $upsertSubscribes = [];
        foreach ($dbProfiles as $dbProfile) {
            if (!($xmlProfile = $xmlProfiles[$dbProfile->email] ?? null)) {
                continue;
            }

            $profileInfo = (new ProfileAdaptor($xmlProfile))();
            $upsertProfiles[] = (new ModelFillAdaptor($profileInfo, $dbProfile))();

            $profileSubscribeModel = $dbProfile->subscribe ?? new ProfileSubscribe();
            $subscribesInfo = (new ProfileSubscribeAdaptor(array_merge($xmlProfile, ['profile_id' => $dbProfile->id])))();
            $upsertSubscribes[] = (new ModelFillAdaptor($subscribesInfo, $profileSubscribeModel))();
        }

        return [$upsertProfiles, $upsertSubscribes, $dbProfiles];
    }
}
