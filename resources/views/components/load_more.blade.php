@props(['href' => null])

@if ($href)
    <a href="{{ $href }}"
       id="load-more"
       class="color-main hover-opacity m-auto mt-2 block w-fit p-md">Загрузить еще</a>
@endif

@vite(['resources/js/lazy_loading.js'])
