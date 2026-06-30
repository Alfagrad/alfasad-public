@php
    $isCatalogue = str(request()->path())->startsWith('catalogue');
@endphp

<div class="header__catalogue-btn">
    <div 
        class="js-categories-modal-trigger-btn catalogue-full"
         title="Каталог продукции">
         <x-menu.burger_btn />
        <span>КАТАЛОГ</span>
    </div>
    
    <x-menu.menu-modal />
</div>

@vite(['resources/js/categories-modal.js'])
