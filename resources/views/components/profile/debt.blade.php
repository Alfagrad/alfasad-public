@can('viewAny', profile()->debt)
    <img src="{{ asset('assets/new/icons/header/debt.png') }}" alt="debt" title="долг">
    <a href="{{ route('profile.index') }}" title="В кабинет" 
        class="profile-debt-link">
        <span>Ваш долг:</span>
        <span class="profile-debt-sum"
            title="Ваш долг - {{ $dept_sum = profile()->debts->sum->sum }} руб">
            {{ $dept_sum }} BYN
        </span>
    </a>
@endcan
