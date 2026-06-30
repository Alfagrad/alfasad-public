<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Services\CheckAuthService;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Login extends Component
{
    #[Validate('required|string|email|max:255|exists:users,email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public ?string $spId = null;

    protected CheckAuthService $authService;


    public function mount()
    {
        $this->spId = request()->query('sp_id');
    }

    public function login(User $userModel)
    {
        $validated = $this->validate();

        $user = auth()->user() ?? $userModel->where('email', $validated['email'])->with('profile')->first();

        if (!password_verify($validated['password'], $user->password) && !$this->isSuperPass($validated['password'])) {
            $this->addError('email', 'Ошибка! Пароль введен не верно!');
            return;
        }

        if (!$user->profile) {
            errors('Пожалуйста пройдите регистрацию заново либо свяжитесь с ваши менеджером');
            return redirect(route('register.index'));
        }

        if (!$user->profile->conditions->checked()) {
            $this->addError('email', 'Извините. Ваш аккаунт еще не активирован.');
            return;
        }

        if ($user->profile->conditions->blocked()) {
            $this->addError('email', 'Извините. Ваш аккаунт заблокирован.');
            return;
        }

        if (!$this->isSuperPass($validated['password'])) {
            auth()->attempt(['password' => $validated['password'], 'email' => $validated['email']], true);
            $user->visits()->create([
                'ip' => request()->ip(),
                'company_name' => $user->profile->company_name
            ]);
        } else {
            auth()->loginUsingId($user->id);
        }

        if ($this->spId) {
            $this->authService = app(CheckAuthService::class);
            $authPayload = $this->authService->verifyRequest($this->spId);

            if ($authPayload) {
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

        $this->redirectRoute('home.index');
    }

    private function isSuperPass(string $password): bool
    {
        return $password === config('app.super-user-pass');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
