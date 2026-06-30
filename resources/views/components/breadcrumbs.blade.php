@php
    $categories = [];
    $current = $category;
    $hasHidden = false;

    while ($current) {
        if ($current->is_hide == 1) {
            $hasHidden = true;
            break; // Останавливаем всё — не показываем хлебные крошки
        }

        if ($current->id_1c !== 1619) {
            $categories[] = $current;
        }

        $current = $current->parent;
    }

    if (!$hasHidden) {
        $categories = array_reverse($categories);
    } else {
        $categories = [];
    }
@endphp

<div class="breadcrumbs">
    <a href="{{ route('home.index') }}" title="Переход на Главную страницу">
        Главная
    </a>

    @forelse ($categories as $cat)
        <span>→</span>
        <a href="{{ route('catalogue.index', $cat->id_1c) }}"
           title="Переход в категорию {{ $cat->name }}">
            {{ $cat->name }}
        </a>
    @empty
        <span>→</span>
        <a href="{{ route('catalogue.index') }}" title="Переход в каталог">
            Каталог
        </a>
    @endforelse

    {{ $slot }}
</div>
