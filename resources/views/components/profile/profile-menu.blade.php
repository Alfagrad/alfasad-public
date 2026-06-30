<div class="profile-menu">

    <div class="header__user-name">
        <a href="{{ route('profile.index') }}" title="В кабинет - {{ profile()->company_name }}">
            @if (count(explode(' ', profile()->name)) > 2)
                {{ explode(' ', profile()->name)[0] }} {{ explode(' ', profile()->name)[1] }}
            @else
                {{ profile()->name }}
            @endif
        </a>
    </div>
    <div class="profile-menu__row">
        <x-profile.debt></x-profile.debt>
    </div>
    <div class="profile-menu__row">
        <img src="{{ asset('assets/new/icons/header/repair.png') }}" alt="repair" title="ремонты">
        <a href="{{ route('profile.repairs') }}"
           title="В кабинет - Мои ремонты"
           id="js-repare-block">
            <span>Ремонты В СЦ:</span>
            <span class="{{ ($repairsCountInWork ?? 0) > 0 ? 'header_repare_in-work' : '' }}"
                  title="{{ $repairsCountInWork ?? 0 }} изделий в работе">
                {{ $repairsCountInWork ?? 0 }}
            </span>
            <span>/</span>
            <span class="{{ ($repairsCountReady ?? 0) > 0 ? 'header_repare_ready' : '' }}"
                  title="{{ $repairsCountReady ?? 0 }} изделий готово">
                {{ $repairsCountReady ?? 0 }}
            </span>
        </a>
    </div>
    <div class="profile-menu__row">
        <img src="{{ asset('assets/new/icons/header/return-cart.png') }}" alt="return-cart">
        <a title="Товары для возврата"
           href="{{ route('profile.admit-return') }}">
            <span>Товары для возврата</span>
        </a>
    </div>
    <div class="profile-menu__row">
        <img src="{{ asset('/assets/new/icons/header-price.png') }}" alt="price">
        <a href="{{ route('price.index') }}"
           title="Сформировать и Скачать прайсы XLS и YML "><span>Скачать прайсы</span></a>
    </div>
    <div class="profile-menu__row">
        <img src="{{ asset('assets/new/icons/header/user-icon.png') }}" alt="user"
             title="В кабинет - {{ profile()->company_name }}">
        <a href="{{ route('profile.index') }}">
            <span>Профиль</span>
        </a>
    </div>
    @if(request()->user()->isEmployee())
        <div class="profile-menu__row">
            @svg('icon-header.menu.stats')
            <a href="{{ route('stats.index') }}">
                <span>Статистика</span>
            </a>
        </div>
    @endif
    <div class="profile-menu__row">
        <img src="{{ asset('assets/new/icons/header/logout.png') }}" alt="user settings">
        <a href="{{ route('logout') }}" title="выйти">
            <span>Выйти</span>
        </a>
    </div>
</div>

