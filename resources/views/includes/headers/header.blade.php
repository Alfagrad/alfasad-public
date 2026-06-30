<header class="header">
    <div class="open_header_menu-line">
        <x-menu.open></x-menu.open>
    </div>
    <div class="header__row">
        <div class="open_main-page_header_logo-line-logo">
            <x-not-auth.logo></x-not-auth.logo>
        </div>
        <x-menu.catalogue_top_btn />
        <x-search />
        <x-profile.profile></x-profile.profile>
    </div>
</header>

@vite(['resources/js/header.js'])