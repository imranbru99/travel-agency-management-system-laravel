import './bootstrap';
import Alpine from 'alpinejs';
import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';

window.Alpine = Alpine;
window.Swiper = Swiper;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-swiper="hero"]').forEach((el) => {
        new Swiper(el, {
            loop: true,
            effect: 'fade',
            autoplay: { delay: 5500, disableOnInteraction: false },
            pagination: { el: el.querySelector('.swiper-pagination'), clickable: true },
        });
    });

    document.querySelectorAll('[data-swiper="testimonials"]').forEach((el) => {
        new Swiper(el, {
            slidesPerView: 1,
            spaceBetween: 24,
            autoplay: { delay: 4500 },
            breakpoints: {
                768: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
            },
            pagination: { el: el.querySelector('.swiper-pagination'), clickable: true },
        });
    });
});
