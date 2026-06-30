<ul class="catalogue__promo">
    @foreach ($promo::cases() as $link)
        @continue($link->disabled())
        <a data-id="{{ $link->value }}"
           href="{{ route($link->route(), [$link->value => $link->value]) }}"
           title="{{ $link->name() }}"
           class="catalogue__promo-link">
            <img src="{{ asset('assets/new/icons/catalogue-promo/' . $link->icon()) }}"
                 class="catalogue__promo-icon">

            <div class="catalogue__promo-name">
                <span >{{ $link->name() }}</span>

                @if (!empty($promoCounts[$link->value]))
                    <div class="flex flex-col items-center">
                        <span class="shrink-0 text-sm font-bold">
                            ({{ $promoCounts[$link->value] }})
                        </span>
                    </div>
                @endif
            </div>

            <img src="{{ asset('assets/new/icons/catalogue-promo/arrow-right.png') }}"
                 class="object-contain">
        </a>
    @endforeach
</ul>
