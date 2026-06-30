import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';

let swiper;

function initSwiper() {
    if (window.innerWidth <= 1200 && !swiper) {
        swiper = new Swiper('.providers__assortment-slider', {
            direction: 'horizontal',
            freeMode: true,
            grabCursor: true,

            breakpoints: {
                0: {
                    slidesPerView: 0.5,
                },
                375: {
                    slidesPerView: 0.75,
                },
                650: {
                    slidesPerView: 1.4,
                },
                768: {
                    slidesPerView: 1.3,
                },
                1023: {
                    slidesPerView: 1.8,
                },
            },
        });
    } else if (window.innerWidth > 1200 && swiper) {
        swiper.destroy(true, true);
        swiper = undefined;
    }
}

initSwiper();
window.addEventListener('resize', initSwiper);