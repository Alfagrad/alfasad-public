<div id="main-logo">
    <a  href="{{ route(auth()->check() ? 'home.index' : 'open.index') }}">
        <img class="main-logo__desktop" src="{{ asset('assets/new/logos/logo_alfasad.png') }}" alt="Alfastok logo"
            title="На главную страницу">
        @if (auth()->check())
            <img class="main-logo__mobile" src="{{ asset('assets/new/logos/logo-alfasad-mobile.png') }}" alt="Alfastok logo">
        @else
            <img class="main-logo__mobile" src="{{ asset('assets/new/logos/logo_alfasad.png') }}" alt="Alfastok logo"
            title="На главную страницу">
        @endif
    </a>
</div>
