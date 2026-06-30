$(document).ready(function () {
    $(document).on({
        mouseenter: function () {
            var big_img_path = $(this).children('.js-zoom-pic').data('path');

            $(this).addClass('hovered')
                .children('.js-zoom-pic')
                .html("<img src='" + big_img_path + "'><div class='bump js-bump'></div>");

            var bottom_interval = ($(document).height() - ($(this).offset().top + 300));
            if (bottom_interval < 175) {
                $(this).children('.js-zoom-pic').css('bottom', '5px').children('.bump').css('bottom', '30px');
            } else {
                $(this).children('.js-zoom-pic').css('top', '5px').children('.bump').css('top', '30px');
            }
        },
        mouseleave: function () {
            $(this).removeClass('hovered').children('.js-zoom-pic').html("");
            $(this).children('.js-zoom-pic').css('top', 'unset').children('.bump').css('top', 'unset');
        }
    }, '.js-zoom-wrapper');

    // для мобил отключение картинки по нажатию
    $(document).on('click', '.js-zoom-pic', function () {
        // $(this).parent('.js-zoom-wrapper').removeClass('hovered');
        $(this).parent('.js-zoom-wrapper').removeClass('hovered').children('.js-zoom-pic').html("");
        $(this).css('top', 'unset').children('.bump').css('top', 'unset');

    });
});
