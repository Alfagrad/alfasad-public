<div class="header_logo1 left-side center h-full">
    <a href="{{ route(auth()->check() ? 'home.index' : 'open.index') }}" class="w-5/6">
        <img class='drop-shadow-md' src="{{ asset('assets/img/logo.png') }}" alt="Alfastok logo"
            title="На главную страницу">
    </a>
</div>
