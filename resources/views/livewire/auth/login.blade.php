<x-modal>

    <x-slot:open>

    @guest
        <div class="open_main-page_header_logo-line-info-wrapper">    
            <div class="open_main-page_header-login">
                <div class="open_main-page_header_dealer-enter open_main-page_header-auth"
                    title="Вход дилера">
                    <a href="{{ route('register.index') }}" class="btn__register">РЕГИСТРАЦИЯ</a>
                    <div x-on:click.prevent="show=true" class="open_main-page_header_dealer-text">ВХОД</div>
                </div>
            </div>
        </div>
    @endguest

    @auth
        <div class="header__user-wrapper">
            <x-profile.profile></x-profile.profile>
        </div>
    @endauth


    </x-slot>

    <x-slot:title>
        <div class="open_popup_title">
            Вход<br><span>в личный кабинет дилера</span>
        </div>
    </x-slot>

    <form class="flex-y-4" wire:submit="login">

        <x-form.email></x-form.email>

        <x-form.password></x-form.password>

        <div class="grid-x-2">
            <x-form.submit class='p-md'>Войти</x-form.submit>

            <span class="btn-soft" wire:click="$dispatch('forgot-password-show')" class='link'>Забыли пароль?</span>
        </div>

    </form>

    <livewire:auth.forgot-password :key="'forgot_password'" />

</x-modal>
