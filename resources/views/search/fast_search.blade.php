@extends('layouts.wide')

@section('content')
<div class="page grid-area-e">

    <div class="container">

        <article>

            <h1>Быстрый поиск</h1>

            <div class="mb-4 flex flex-wrap gap-4">
                    <div id="search-block"
                        class="">

                        <div class="header_search-line">

                            <input type="text"
                                id="fast-search-keywords"
                                name="keywords"
                                placeholder="Поиск по каталогу"
                                autocomplete="off"
                                value="{{ request()->keywords ?? '' }}">

                            <button id="fast-search-clear" type="button" class="text-red-500 hover:text-red-700 font-bold">✕</button>

                            <button id="fast-search-btn" title="Искать">
                                &#x1F50E;&#xFE0E;
                            </button>

                        </div>

                        <div id="fast-search-types"
                            class="fast-search-result absolute hidden w-full bg-white opacity-0 transition-opacity z-10">

                            <div id="fast-search-result"
                                class="space-y-2">
                            </div>

                        </div>

                    </div>
            </div>
        </article>

    </div>

</div>
<style>
    .image-loader-container {
        position: relative;
        min-width: 64px;
        min-height: 64px;
    }

    .image-loader-container img {
        position: relative;
        z-index: 2;
        opacity: 0; /* Добавляем для плавного появления */
        transition: opacity 0.3s ease;
    }

    .image-loader-container img.loaded {
        z-index: 3;
        opacity: 1; /* Показываем изображение */
    }

    .image-loader {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 24px;
        height: 24px;
        border: 2px solid #f3f3f3;
        border-top: 2px solid #3498db;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        z-index: 1;
    }

    @keyframes spin {
        0% { transform: translate(-50%, -50%) rotate(0deg); }
        100% { transform: translate(-50%, -50%) rotate(360deg); }
    }

    /* Скрываем лоадер когда изображение загружено */
    .image-loader-container.loaded .image-loader {
        display: none;
    }
</style>

<script>
    const fastSearchInput = document.getElementById('fast-search-keywords');
    const clearFastSearchBtn = document.getElementById('fast-search-clear');
    const fastSearchBtn = document.getElementById('fast-search-btn');
    const searchResult = document.getElementById('fast-search-result');
    const searchTypes = document.getElementById('fast-search-types');

    // Функция для выполнения поиска
    async function performSearch(searchTerm) {
        if (!searchTerm || searchTerm.length < 2) {
            searchTypes.classList.add('hidden');
            return;
        }

        try {
            // Показываем индикатор загрузки
            //searchResult.innerHTML = '<div class="text-center p-4">Поиск...</div>';
            searchTypes.classList.remove('hidden');
            searchTypes.classList.remove('opacity-0');
            
            // Выполняем AJAX запрос
            const response = await fetch(`/search/fast/api?search=${encodeURIComponent(searchTerm)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            
            if (!response.ok) {
                throw new Error('Ошибка сервера');
            }
            
            const items = await response.json();
            
            // Отображаем результаты
            displaySearchResults(items);
            
        } catch (error) {
            console.error('Ошибка поиска:', error);
            searchResult.innerHTML = '<div class="text-red-500 p-4">Ошибка при выполнении поиска</div>';
        }
    }

    // Функция для отображения результатов
   function displaySearchResults(items) {
        if (!items || items.length === 0) {
            searchResult.innerHTML = '<div class="text-gray-500 p-4">Ничего не найдено</div>';
            return;
        }
        
        let html = '';
        items.forEach(item => {
            html += `
                <div class="fast-search-item p-3 border-b hover:bg-gray-50 cursor-pointer" data-id="${item.id}">
                    <div class="flex items-start gap-3">
                        <!-- Используем data-src для ленивой загрузки -->
                        <div class="image-loader-container w-16 h-16 bg-gray-100">
                            <img 
                                data-src="/storage/ut_1c8/item-images/${item.id_1c}_00_sm.jpg" 
                                src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1 1'%3E%3C/svg%3E"
                                alt="img" 
                                class="lazy-image w-16 h-16 object-cover bg-gray-100"
                                loading="lazy"
                            >
                            <div class="image-loader"></div>
                        </div>
                        <a href="/item/${item.id_1c}" target="_blank" class="fast-search-item__link flex-1">
                            <div class="font-semibold">${escapeHtml(item.name)}</div>
                            ${item.price_mr ? `<span class="text-green-600">${item.price_mr} byn</span>` : 'цена не указана'}
                        </a>
                    </div>
                </div>
            `;
        });
        
        searchResult.innerHTML = html;
        
        // Инициализируем ленивую загрузку
        initLazyLoading();
    }

    // Функция для ленивой загрузки изображений
    function initLazyLoading() {
        const lazyImages = document.querySelectorAll('.lazy-image');
        
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        const container = img.closest('.image-loader-container'); // Находим контейнер

                        // Добавлен обработчик onload
                        img.onload = function() {
                            this.classList.add('loaded');
                            // Добавляем класс loaded к контейнеру, чтобы скрыть лоадер
                            if (container) {
                                container.classList.add('loaded');
                            }
                        };

                        // Обработчик ошибки загрузки
                        img.onerror = function() {
                            // Если изображение не загрузилось, тоже скрываем лоадер
                            if (container) {
                                container.classList.add('loaded');
                            }
                            // Можно показать заглушку
                            this.src = '/storage/no-image.jpg';
                        };

                        img.src = img.dataset.src;
                        img.classList.remove('lazy-image');
                        observer.unobserve(img);
                    }
                });
            }, {
                rootMargin: '50px 0px',
                threshold: 0.01
            });
            
            lazyImages.forEach(img => imageObserver.observe(img));
        } else {
            // Fallback для старых браузеров
            lazyImages.forEach(img => {
                const container = img.closest('.image-loader-container');
                img.onload = function() {
                    this.classList.add('loaded');
                    if (container) {
                        container.classList.add('loaded');
                    }
                };
                img.onerror = function() {
                    if (container) {
                        container.classList.add('loaded');
                    }
                    this.src = '/storage/ut_1c8/no-image.jpg';
                };
                img.src = img.dataset.src;
            });
        }
    }

    // Функция для экранирования HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Поиск при вводе текста (с задержкой для оптимизации)
    let searchTimeout;
    fastSearchInput.addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        const value = e.target.value.trim();
        
        searchTimeout = setTimeout(() => {
            performSearch(value);
        }, 0); // Задержка 0ms после окончания ввода
    });

    // Поиск по клику на кнопку
    if (fastSearchBtn) {
        fastSearchBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const value = fastSearchInput.value.trim();
            performSearch(value);
        });
    }

    // Очистка поиска
    if (clearFastSearchBtn) {
        clearFastSearchBtn.addEventListener('click', (e) => {
            fastSearchInput.value = '';
            searchTypes.classList.add('hidden');
            searchTypes.classList.add('opacity-0');
        });
    }

    // Закрытие результатов при клике вне блока поиска
    document.addEventListener('click', (e) => {
        if (!searchTypes.contains(e.target) && !fastSearchInput.contains(e.target)) {
            searchTypes.classList.add('hidden');
            searchTypes.classList.add('opacity-0');
        }
    });

    // Поиск по нажатию Enter
    fastSearchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            const value = fastSearchInput.value.trim();
            performSearch(value);
        }
    });

</script>
@endsection