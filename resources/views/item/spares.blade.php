<div x-data="{ scheme: 1, show: true }"
     class="item-page_spares-block price-types-togglable-block">

    <div class="header">Запчасти</div>

    <div class="spare-tabs-block">
        @foreach ($schemes as $sch)
            <div @click="scheme = {{ $loop->iteration }}"
                 class="spare-tab-element"
                 :class="{ 'active': scheme === {{ $loop->iteration }} }">
                {{ $sch->name }}
            </div>
        @endforeach
    </div>

    @foreach ($schemes as $index => $sch)
        <div x-show="scheme === {{ $loop->iteration }}"
             x-transition>

            <div class="scheme-img-block js-scheme js-scheme-{{ $loop->iteration }}">

                <div @click="show=!show"
                     class="scheme-img-toggler js-img-view-toggler">
                    <span class="js-but-name">Скрыть/Показать схему</span>
                    @include('svg.phones_arrow_ico')
                </div>

                <div x-show="show"
                     x-transition
                     class="view-img js-big-pic-scheme"
                     :class="{ 'active': {{ $index }} === 0 }" >
                    <img src="{{ asset('storage/ut_1c8/scheme-images/' . $sch->image) }}"
                         title="Схема {{ $sch->name }}"
                         alt="Схема {{ $sch->name }}">
                </div>

            </div>

            <x-catalogue.spares :items="$sch->spares->sortBy('pivot.position')"
                                :schemeNumber="$loop->iteration"></x-catalogue.spares>

        </div>
    @endforeach

</div>
