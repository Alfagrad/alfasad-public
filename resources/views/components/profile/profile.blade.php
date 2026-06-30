@guest
    <livewire:auth.login :key="'login-' . uniqid()" />
@else
    <div x-data="{ open: false }"
        @toggle-user-menu.window="open = !open"
        @click.outside="
            if (!$event.target.closest('.mobile-user-menu-trigger')) {
                open = false
            }
        "
        class="header__user">
        <div class="header__user-block">
            @if (auth()->check())
                <a 
                    class="mobile-user-menu-trigger header__user-settings-img" 
                    @click="open = !open" 
                    href="javascript:void(0);" 
                    title="меню профиля">
                    <img src="{{ asset('assets/new/icons/header/user-settings.png') }}" alt="user settings">
                </a>
                <div class="header__user-cart">
                    <livewire:mini-cart :carts="profile()->cart->mini()"></livewire:mini-cart>
                </div>
                <div x-show="open" 
                     x-cloak
                     class="header__user-menu">
                    <x-profile.profile-menu></x-profile.profile-menu>
                </div>
            @endif
        </div>
    </div>
@endguest
