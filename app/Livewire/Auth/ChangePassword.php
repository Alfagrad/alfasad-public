<?php

namespace App\Livewire\Auth;

use App\Livewire\Traits\TextMessages;
use App\Rules\Password;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ChangePassword extends Component
{

    use TextMessages;

    #[Validate([new Password])]
    public string $password = '';

    public function update(): void
    {
        $validated = $this->validate();

        $user = auth()->user();

        $validated['password'] = bcrypt($validated['password']);

        $this->addTextIf($user->update($validated), 'Пароль успешно обновлен', errorText('Пароль не обновлен'));
    }

    public function render()
    {
        return view('livewire.auth.change-password');
    }
}
