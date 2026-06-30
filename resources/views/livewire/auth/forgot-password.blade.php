<x-modal title="Напомнить пароль">

    <div x-on:forgot-password-show.window="show=true"></div>

    <form wire:submit="update" class="flex-y-4">

        <x-text_messages></x-text_messages>

        <x-form.email></x-form.email>

        <div class="grid-x-2">
            <x-form.submit class='p-md'>Напомнить</x-form.submit>
            <a href="{{ route('register.index') }}" class="btn-soft">Регистрация</a>
        </div>

    </form>

</x-modal>
