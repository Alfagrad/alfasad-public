<?php

namespace App\Http\Controllers\Mail;

use App\Mail\BannerClickProfileMail;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendProfileInfoController extends Controller
{
    public function trackProfile(Request $request)
    {
        $bannerData = [
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'click_time' => now()->format('Y-m-d H:i:s')
        ];

         /** current profile */
        $profile = $request->user()->profile()->first();

        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Пользователь не авторизован'
            ], 401);
        }

        /** emeail for sendin notification */
        $notificationEmails = [
            env('MAIL_VED'),
        ];

        try {
            foreach ($notificationEmails as $email) {
                Mail::to($email)->send(new BannerClickProfileMail($profile));
            }

            return response()->json([
                'success' => true,
                'message' => 'Клик зарегистрирован',
            ]);

        } catch (\Exception $e) {
            Log::error('Ошибка отправки email о клике по баннеру: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Ошибка обработки клика',
            ], 500);
        }
    }
}