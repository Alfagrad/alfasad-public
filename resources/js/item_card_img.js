// функция zoom при наведении на картинку
function applyZoom(selector, scale = 1) {
	if ($(window).width() <= 1260) return;

	const $img = $(selector + ' img');
	const options = {
		width: 450,
		height: 450,
		border: '3px solid #870020',
		scale: scale
	}

	$img.blowup('destroy');
	$img.blowup(options);
}

$(document).ready(function () {
	// zoom при наведении на картинку
	applyZoom('.js-big-pic.active');

	// определяем количество изображений
	var img_count = $('.js-big-images').data('img-count');

	// обработка по нажатию на маленькие изображения
	$('.js-img').click(function () {
		// удаляем класс у всех
		$('.js-img').removeClass('active');
		// добавляем класс у требуемой
		$(this).addClass('active');

		// определяем номер изображения
		var img_num = $(this).data('img-num');
		// скрываем все большие изображения
		$('.js-big-pic').fadeOut('600').removeClass('active');
		// отображаем по номеру
		$('[data-big-img-nun=' + img_num + ']').fadeIn('600').addClass('active');

		// zoom при наведении на картинку
		applyZoom('.js-big-pic.active');
	});

    let currentImgIndex = 1; // стартуем с первой

    function activateImage(index) {
        const $target = $('.js-img[data-img-num="' + index + '"]');
        const $container = $('.item-page_thumb-images_');

        if ($target.length) {
            currentImgIndex = index;
            $target.trigger('click');

            // Точная прокрутка к активной миниатюре
            const containerTop = $container.offset().top;
            const targetTop = $target.offset().top;

            const scrollOffset = targetTop - containerTop + $container.scrollTop() - 40;

            $container.animate({
                scrollTop: scrollOffset
            }, 300);
        }
    }

	if (location.hash == '#slide-video') {
		activateImage(2);
	}

    $('.arrow-up').click(function () {
        if (currentImgIndex > 1) {
            activateImage(currentImgIndex - 1);
        }
    });

    $('.arrow-down').click(function () {
        const total = $('.js-img').length;
        if (currentImgIndex < total) {
            activateImage(currentImgIndex + 1);
        }
    });



    // обработка нажатия правой стрелки
	$('.js-right').click(function () {
		// определяем номер текущего изображения
		var big_img_num = $('.js-big-pic.active').data('big-img-nun');
		// если равно количеству изображений, переопределяем
		if (big_img_num == img_count) big_img_num = 0;

		// скрываем все большие изображения
		$('.js-big-pic').fadeOut('600').removeClass('active');
		// отображаем по следующему номеру
		$('[data-big-img-nun=' + (big_img_num + 1) + ']').fadeIn('600').addClass('active');

		// удаляем класс у всех маленьких изображений
		$('.js-img').removeClass('active');
		// добавляем класс у требуемой
		$('[data-img-num=' + (big_img_num + 1) + ']').addClass('active');

		// zoom при наведении на картинку
		applyZoom('.js-big-pic.active');
	});

	// обработка нажатия левой стрелки
	$('.js-left').click(function () {
		// определяем номер текущего изображения
		var big_img_num = $('.js-big-pic.active').data('big-img-nun');
		// если равно количеству изображений, переопределяем
		if (big_img_num == 1) big_img_num = img_count + 1;

		// скрываем все большие изображения
		$('.js-big-pic').fadeOut('600').removeClass('active');
		// отображаем по следующему номеру
		$('[data-big-img-nun=' + (big_img_num - 1) + ']').fadeIn('600').addClass('active');

		// удаляем класс у всех маленьких изображений
		$('.js-img').removeClass('active');
		// добавляем класс у требуемой
		$('[data-img-num=' + (big_img_num - 1) + ']').addClass('active');

		// zoom при наведении на картинку
		applyZoom('.js-big-pic.active');
	});

	$(function () {
		$("[data-fancybox]").fancybox({
			loop: true
		});
	});

});

document.addEventListener('livewire:init', () => {

    Livewire.on('spares-loaded', () => {
		setTimeout(() => {
			applyZoom('.js-big-pic-scheme.active', 2);
		}, 50);
    });

	document.addEventListener('click', function (event) {
		if (event.target.classList.contains('spare-tab-element')) {

			const tabs = document.querySelectorAll('.js-big-pic-scheme');

			if(tabs.length === 2) {				
				tabs.forEach(tab => {
					if(tab.classList.contains('active')) {
						tab.classList.remove('active');
					} else {
						tab.classList.add('active');
					}
				})
			}

			applyZoom('.js-big-pic-scheme.active', 2);
		}
	});

});
