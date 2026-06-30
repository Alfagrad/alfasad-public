<?php

namespace App\Http\Controllers\Open;

use App\Http\Controllers\Controller;
use App\Services\CheckAuthService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class Index extends Controller
{
    protected CheckAuthService $authService;

    public function __construct(CheckAuthService $authService)
    {
        $this->authService = $authService;
    }

    public function __invoke(Request $request): View|RedirectResponse
    {
        if (auth()->check()) {

            if ($request->input('sp_id')) {
                $spId = $request->input('sp_id');
                $authPayload = $this->authService->verifyRequest($spId);

                if ($authPayload && $spId) {
                    try {
                       $this->authService->sendRequestToTgBot($authPayload);
                       session()->flash('note', 'Вы успешно авторизовались.');
                    } catch (\Exception $e) {
                        \Log::error('Exception when sending to Telegram bot', [
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            }

            return redirect()->route('home.index');
        }

        return view('open.index');
    }
}
