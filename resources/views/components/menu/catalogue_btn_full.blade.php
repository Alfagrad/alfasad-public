@php
    $isCatalogue = str(request()->path())->startsWith('catalogue');
@endphp

<div class="">
    <div 
        class="js-categories-modal-trigger catalogue-full"
         title="Каталог продукции">
         <x-menu.burger_btn />
        <span>КАТАЛОГ</span>
    </div>
    
    <x-menu.full-menu />
</div>

@vite(['resources/js/categories.js'])
