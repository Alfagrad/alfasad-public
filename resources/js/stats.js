import DataTable from "datatables.net";
import 'datatables.net-dt/css/dataTables.dataTables.css';
import languageRu from 'datatables.net-plugins/i18n/ru.json';

const filterDateFrom = () => $('.js-filter [name=date_from]').val();

const filterDateTo = () => $('.js-filter [name=date_to]').val();

const filterCategories = () => {
    let categories = [];

    if ($('[name=all_categories]').is(':checked')) {
        return ['all'];
    }

    $('[name=category]:checked').each((_, item) => {
        categories.push($(item).val());
    });

    return categories;
};

$(() => {
    $('.js-arrow').on('click', (event) => {
        event.preventDefault();

        $(event.target)
            .closest('.js-arrow')
            .toggleClass('rotate-180');

        $(event.target)
            .closest('.js-category')
            .find('.js-sub-categories')
            .slideToggle();
    });

    const table = new DataTable('#stats', {
        processing: true,
        serverSide: true,
        searching: false,
        ordering: true,
        language: languageRu,
        ajax: {
            url: '/stats',
            type: 'POST',
            data: (data) => {
                data.dateFrom = filterDateFrom();
                data.dateTo = filterDateTo();
                data.categories = filterCategories();
            },
        },
        columns: [
            {data: 'date', name: 'date', title: 'Дата', className: 'dt-nowrap'},
            {data: 'item', name: 'item', title: 'Товар'},
            {data: 'category', name: 'category', title: 'Категория'},
            {data: 'authorizedCount', name: 'authorizedCount', title: 'Визиты авторизованных'},
            {data: 'anonymousCount', name: 'anonymousCount', title: 'Анонимные визиты'},
        ],
        columnDefs: [
            {targets: '_all', orderSequence: ['asc', 'desc']},
        ],
        order: [[0, 'desc']]
    });

    $('.js-filter')
        .on('click', '.apply-filter', () => {
            table.ajax.reload(null, true);
        })
        .on('change', '[name=all_categories]', (event) => {
            $('[name=category]').prop('checked', event.target.checked);
        })
        .on('change', '[name=category]', (event) => {
            $(event.target)
                .closest('.js-category')
                .find('.js-sub-categories [name=category]')
                .prop('checked', event.target.checked);
        });
});
