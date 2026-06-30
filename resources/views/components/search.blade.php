<div id="search"
     class="search-form-wrapper">

    <form id="search-form"
          class="relative"
          action="{{ route('search.page') }}"
          data-ajax = "{{ route('search.ajax') }}"
          method="get">

        <div id="search-block"
             class="">

            <div class="header_search-line">

                <input type="text"
                       id="search-keywords"
                       name="keywords"
                       placeholder="Поиск по каталогу"
                       autocomplete="off"
                       value="{{ request()->keywords ?? '' }}">

                <input type="hidden"
                       name='search_type'
                       value='{{ $activeType }}'>

                <button id="search-clear" type="button" class="text-red-500 hover:text-red-700 font-bold">✕</button>

                <button type="submit"
                        title="Искать">
                    &#x1F50E;&#xFE0E;
                </button>

            </div>

            <div id="search-types"
                 class="jb absolute hidden w-full bg-white opacity-0 transition-opacity p-md-square">

                <div class="w-full flex-x-2">

                    @foreach ($searches as $search)
                        <button data-search-type="{{ $search->value }}"
                                @class([
                                    'p-xs md:p-md mb-2 md:mb-0 font-bold  hover:underline',
                                    'text-main' => $activeType == $search->value,
                                ])>{{ $search->title() }}</button>
                    @endforeach

                </div>

                <div id="search-result"
                     class="space-y-2">
                </div>

            </div>

        </div>

        <div id="search-item-mini"
             class='absolute w-[350px] border-l border-main bg-white'>
        </div>

    </form>

</div>

@vite(['resources/js/search.js'])
