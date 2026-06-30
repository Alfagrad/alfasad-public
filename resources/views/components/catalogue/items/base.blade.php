<div id="items"
     {{ $attributes->class([
         'grid catalog-page_catalog-lines-block custom-scrollbar price-types-togglable-block',
         'grid-cols-[4rem_auto_4rem_4rem_4rem_5rem_5rem]' => request()->routeIs('catalogue.*'),
     ]) }}>

    <div data-loading
         class="hidden h-3/4 w-full">
        <div class="spinner m-auto mt-1/10 aspect-square w-1/5 border-4"></div>
    </div>

    {{ $slot }}
</div>
