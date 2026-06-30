import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';

const swiper = new Swiper('.open_main-page_slider', {
    slidesPerGroup: 1,
    speed: 1000,
    
    autoplay: {
        delay: 3000,
        disableOnInteraction: false,
    },

    direction: 'horizontal', // по умолчанию

    breakpoints: {
        0: {
            direction: 'vertical',
            slidesPerView: 3,
            loop: true,
            nested: true,
            allowTouchMove: false,
            simulateTouch: false,
            touchStartPreventDefault: false,
            autoplay: {
                reverseDirection: true,
            },
        },
        768: {
            direction: 'horizontal',
            slidesPerView: 3,
            loop: true,
            allowTouchMove: true,
            autoplay: {
                reverseDirection: false,
            },
        }
    }
});

const swiperBanner = new Swiper('.open_main-page_banner-block-slider', {
    slidesPerGroup: 1,

    direction: 'horizontal',

    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
});

const swiperCategories = new Swiper('.open_main-page-categories-slider', {
    slidesPerGroup: 1,
    slidesPerView: 'auto', 
    direction: 'horizontal',

    navigation: {
        nextEl: '.categories-slider.swiper-button-next',
        prevEl: '.categories-slider.swiper-button-prev',
    },

    breakpoints: {
        0: {
            slidesPerView: 3,
        },
        480: {
            slidesPerView: 5,
        },
        1024: {
            slidesPerView: 8,
        },
        1200: {
            slidesPerView: 10,
        },
    },
});

const swiperBrands = new Swiper('.open_main-page_brands', {
    slidesPerGroup: 1,
    slidesPerView: 'auto', 
    direction: 'horizontal',

    navigation: {
        nextEl: '.brands-slider.swiper-button-next',
        prevEl: '.brands-slider.swiper-button-prev',
    },

    breakpoints: {
        0: {
            slidesPerView: 1,
        },
        768: {
            slidesPerView: 2,
        },
        1023: {
            slidesPerView: 10,
        },
    },
});