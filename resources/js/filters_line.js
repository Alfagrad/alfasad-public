import ItemsSortedEvent from "./events/ItemsSortedEvent";

$(document).ready(function () {

    // поиск по слову ***********************************************
    $('.js-word-filter').on('change input', function () {
        // получаем слово
        var filter_word = $(this).val();
        // ищем
        search_filter_word(filter_word);
    })

    function search_filter_word(filter_word = '') {

        // переводим в нижний регистр
        filter_word = filter_word.toLowerCase();

        $('.js-item-element.js-filtred-item').each(function (е) {
            // $('.js-item').each(function (е) {
            // берем имя товара, переводим в нижний регистр
            var item_name = $(this).data('name').toLowerCase();
            // ищем подстроку, если нет, прячем позицию
            if (item_name.indexOf(filter_word) !== -1) {
                $(this).show('100');
                // $(this).slideDown('100');
            } else {
                $(this).hide('100');
                // $(this).slideUp('100');
            }
        });

    }

    /** Переключение видимости колонок цен */
    var grid
    $('.js-opt-button, .js-purcent-button, .js-mr-button').click(function () {
        /** Имя куки и идентификатор столбца в сетке */
        let cookie = ''
        let key
        if ($(this).hasClass('js-opt-button')) {
            cookie = 'opt_state'
            key = 2
        } else if ($(this).hasClass('js-purcent-button')) {
            cookie = 'purcent_state'
            key = 3
        } else if ($(this).hasClass('js-mr-button')) {
            cookie = 'mr_state'
            key = 4
        } else {
            return
        }

        // переключаем класс
        $(this).toggleClass('active');

        // переопределяем куку
        if ($(this).hasClass('active')) {
            $.cookie(cookie, 1, { expires: 7, path: '/' });
        } else {
            $.cookie(cookie, 0, { expires: 7, path: '/' });
        }

        /** Находим класс сетки и получаем из него ширины столбцов */
        if (!grid) {
            grid = $('.items')[0].className.split(' ').find(c => c.includes('catalogue:grid-cols-['));
        }
        let gridNew = grid.match(/\[(.*?)\]/)[1].split('_')

        /** Переключаем ширину столбца по идентификатору */
        gridNew[key] = gridNew[key] === '4rem' ? '0rem' : '4rem';

        /** Собираем новый класс сетки */
        grid = grid.replace(/\[(.*?)\]/, `[${gridNew.join('_')}]`)

        /** Применяем новый класс сетки */
        $('.items').removeClass((index, classNames) => classNames.split(' ').filter(cls => cls.includes('catalogue:grid-cols-[')).join(' ')).addClass(grid)

        /** Скрытие столбцов  в мобильной версии */
        $(`.js-item > div:nth-child(${key + 1})`).toggleClass('hidden catalogue:grid').toggleClass('grid')

        /** Переключение видимости уценки, аналогов и в карточке товара в поиске */
        if (key === 2) {
            $('.js-sub-item-price').toggleClass('hidden')
            $('.js-opt').toggleClass('hidden').toggleClass('flex')
        }

        if (key === 4) {
            $('.js-mrc').toggleClass('hidden').toggleClass('flex')
        }
    });

    // фильтры отображения товаров **************************************
    // отображение архивных
    $('.js-archive-button').click(function () {
        $(this).toggleClass('active');
        $('.js-cat-header.is_archive_cat').slideToggle('100');
        $('.js-cat-header.is_archive_cat').each(function () {
            if (!$(this).find('.js-catalog-toggler').hasClass('toggled')) {
                $(this).next('.items-line-block').slideToggle('100');
            }
        });
    });

    // новинки и акции
    $('.js-new-button, .js-action-button').click(function () {

        // переключатель активности кнопок
        if (!$(this).hasClass('active')) {
            $(this).addClass('active');
        } else {
            $(this).removeClass('active');
        }

        // прячем все строки, удаляем класс js-filtred-item
        $('.js-item-element').removeClass('js-filtred-item').hide();

        // если не активны кнопки, отображаем все позици
        if (!$('.js-new-button, .js-action-button, .js-in-price-button, .js-in-way-button, .js-reserve-button').hasClass('active')) {
            $('.js-all-button').addClass('active');

            // добавляем всем элементам класс js-filtred-item, отображаем
            $('.js-item-element').addClass('js-filtred-item').slideDown('100');

            // прячем аналоги, если товар есть в наличии
            $('.js-sort-item.js-count-1').each(function () {
                $('.js-item-' + $(this).data('id-1c')).hide();
            });

        }

        // отображение новинок
        if ($('.js-new-button').hasClass('active')) {

            // отключаем фильтр наличия
            $('.js-all-button, .js-in-price-button, .js-in-way-button, .js-reserve-button').removeClass('active');

            // добавляем класс js-filtred-item, если его нет
            $('.js_new_item').each(function () {
                if (!$(this).hasClass('js-filtred-item')) {
                    $(this).addClass('js-filtred-item');
                }
            });

            // показываем новинки
            $('.js_new_item').slideDown('100');

        }

        // отображаем акции
        if ($('.js-action-button').hasClass('active')) {

            // отключаем фильтр наличия
            $('.js-all-button, .js-in-price-button, .js-in-way-button, .js-reserve-button').removeClass('active');

            // добавляем класс js-filtred-item, если его нет
            $('.js_action').each(function () {
                if (!$(this).hasClass('js-filtred-item')) {
                    $(this).addClass('js-filtred-item');
                }
            });

            // показываем акции
            $('.js_action').slideDown('100');

        }

        // применяем фильтр по слову
        search_filter_word();
    });


    $('.js-in-price-button, .js-in-way-button, .js-reserve-button').click(function () {

        // переключатель активности кнопок
        if (!$(this).hasClass('active')) {
            $(this).addClass('active');
        } else {
            $(this).removeClass('active');
        }

        // прячем все строки
        $('.js-item-element').removeClass('js-filtred-item').hide();

        // если не активны кнопки, отображаем все позици
        if (!$('.js-new-button, .js-action-button, .js-in-price-button, .js-in-way-button, .js-reserve-button').hasClass('active')) {
            $('.js-all-button').addClass('active');

            // добавляем всем элементам класс js-filtred-item, отображаем
            $('.js-item-element').addClass('js-filtred-item').slideDown('100');

            // прячем аналоги, если товар есть в наличии
            $('.js-sort-item.js-count-1').each(function () {
                $('.js-item-' + $(this).data('id-1c')).hide();
            });
        }

        // отображение В наличии
        if ($('.js-in-price-button').hasClass('active')) {
            // отключаем фильтр все, новинки, акции
            $('.js-all-button, .js-new-button, .js-action-button').removeClass('active');

            // добавляем класс js-filtred-item, если его нет
            $('.js-avalible-item').each(function () {
                if (!$(this).hasClass('js-filtred-item')) {
                    $(this).addClass('js-filtred-item');
                }
            });

            // показываем в наличии
            $('.js-avalible-item').slideDown('100');

        }

        // отображение В пути
        if ($('.js-in-way-button').hasClass('active')) {
            // отключаем фильтр все, новинки, акции
            $('.js-all-button, .js-new-button, .js-action-button').removeClass('active');

            // добавляем класс js-filtred-item, если его нет
            $('.js-soon').each(function () {
                if (!$(this).hasClass('js-filtred-item')) {
                    $(this).addClass('js-filtred-item');
                }
            });

            // показываем в те что прибудут
            $('.js-soon').show();
        }

        // отображение В резерве
        if ($('.js-reserve-button').hasClass('active')) {

            // отключаем фильтр все, новинки, акции
            $('.js-all-button, .js-new-button, .js-action-button').removeClass('active');

            // добавляем класс js-filtred-item, если его нет
            $('.js-reserve').each(function () {
                if (!$(this).hasClass('js-filtred-item')) {
                    $(this).addClass('js-filtred-item');
                }
            });

            // показываем в те что в резерве
            $('.js-reserve').slideDown('100');
        }

        // применяем фильтр по слову
        search_filter_word($('.js-word-filter').val());

    });

    // нажатие кнопки Все
    $('.js-all-button').click(function () {

        $(this).addClass('active');

        // добавляем класс js-filtred-item, если его нет
        $('.js-item-element').each(function () {
            if (!$(this).hasClass('js-filtred-item')) {
                $(this).addClass('js-filtred-item');
            }
        });

        // показываем все элементы
        $('.js-item-element').slideDown('100');

        console.log($(this));

        // прячем аналоги, если товар есть в наличии
        $('.js-sort-item.js-count-1').each(function () {
            $('.js-item-' + $(this).data('id-1c')).hide();
        });

        // отключаем все фильтры
        $('.js-new-button, .js-action-button, .js-in-price-button, .js-in-way-button, .js-reserve-button').removeClass('active');

        // применяем фильтр по слову
        search_filter_word();

    });

    // сортировка товаров **************************************
    $('.js-a-z, .js-price-a-z, .js-price-z-a, .js-sort-availability').click(function (e) {

        $('.js-a-z, .js-price-a-z, .js-price-z-a, .js-sort-availability').removeClass('active');

        $(this).addClass('active');

        let sort = ''
        if ($(this).hasClass('js-sort-availability')) {
            sort = 'availability-asc';
        } else if ($(this).hasClass('js-a-z')) {
            sort = 'name-asc';
        } else if ($(this).hasClass('js-price-a-z')) {
            sort = 'price-asc';
        } else if ($(this).hasClass('js-price-z-a')) {
            sort = 'price-desc';
        }

        return window.dispatchEvent(new ItemsSortedEvent(sort, e));
    });
});
