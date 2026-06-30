<div>

    <form class="flex-y-4" wire:submit="login">

        <x-form.email></x-form.email>

        <x-form.password></x-form.password>

        <div class="text-right">
            <span wire:click="$dispatch('forgot-password-show')" class='link'>Забыли пароль?</span>
        </div>

        <div class="grid-x-2">
            <x-form.submit class='p-md'>Войти</x-form.submit>
            <a href="{{ route('register.index') }}" class="btn-soft">Регистрация</a>
        </div>

    </form>

</div>
