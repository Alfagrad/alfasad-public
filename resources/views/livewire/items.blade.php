<div class='w-full'>
    @if ($category ?? false)
        <x-breadcrumbs :$category></x-breadcrumbs>
    @endif

    <div wire:loading
         class="h-3/4 w-full">
        <div class="spinner m-auto mt-1/10 aspect-square w-1/5 border-4"></div>
    </div>

    <div wire:loading.remove>
        @foreach ($categories ?? [] as $cat)
            @continue($cat->items->count() <= 0)

            <x-catalogue.catalogue :category="$cat"
                                   :items="$cat->items"></x-catalogue.catalogue>
        @endforeach
    </div>

</div>
