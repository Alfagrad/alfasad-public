<?php

namespace App\Livewire\Auth;

use App\Actions\PasswordGenerator;
use App\Events\PasswordRestoredEvent;
use App\Livewire\Traits\TextMessages;
use App\Models\User;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ForgotPassword extends Component
{

    use TextMessages;

    #[Validate('required|email|exists:users,email')]
    public string $email = '';

    public function update(): void
    {

        $validated = $this->validate();

        // contact - то есть контактрная информация, так как в будущем может будет и телефон.

        $user = User::where('email', $validated['email'])->first();

        $password = app(PasswordGenerator::class)();
        $user->password = bcrypt($password);

        if ($user->save()) {
            event(new PasswordRestoredEvent($validated['email'], $password));
            $this->addTextSuccess('На ваш E-Mail отправлен новый пароль');
            return;
        }

        $this->addTextSuccess('Произошла ошибка при сбросе пароля. Пожалуйста попробуйте еще раз или свяжитесь с вашим менеджером');
    }

    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}
