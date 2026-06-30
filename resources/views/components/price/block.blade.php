@props(['category', 'divClass' => '', 'inputClass' => ''])

<label {{ $attributes->merge(['class' => 'category-line']) }}>

    <div class="input {{ $divClass }}">
        <input class="js-for-all {{ $inputClass }}"
               type="checkbox"
               name="categories[]"
               value="{{ $category->uuid }}"
               checked>
    </div>

    <div class="name">
        {{ $category->name }}
    </div>

    {{ $slot }}

</label>
