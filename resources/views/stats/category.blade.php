@use(App\Models\Category)

@php
    /** @var Category $category */
@endphp

<div class="js-category">
    <div class="category-line flex items-center gap-3" data-level="{{ $level }}">
        <label class="flex items-center gap-2">
            <input type="checkbox" name="category" value="{{ $category->uuid }}" checked>
            <div class="name">{{ $category->name }}</div>
        </label>

        @if($level === 0)
            <div class="arrow transition-transform duration-300 js-arrow" title="Развернуть">
                @svg('icon-arrow')
            </div>
        @endif
    </div>

    @if($category->descendants)
        <div class="sub-categories-block js-sub-categories">
            @foreach($category->descendants as $subCategory)
                @include('stats.category', ['category' => $subCategory, 'level' => $level + 1])
            @endforeach
        </div>
    @endif
</div>
