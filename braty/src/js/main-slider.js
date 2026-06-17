jQuery(document).ready(function ($) {

    // === 1. Головний слайдер продукту (з мініатюрами) ===
    if ($('#productImageSlider').length && $('#productMainImage').length) {

        // Спочатку ініціалізуємо слайдер МІНІАТЮР
        var productThumbsSlider = new Swiper("#productImageSlider", {
            loop: true, // <--- ДОДАНО: Зациклити
            spaceBetween: 10,
            slidesPerView: 4, 
            freeMode: true,
            watchSlidesProgress: true,
            breakpoints: {
                0: { slidesPerView: 3, spaceBetween: 10 },
                768: { slidesPerView: 4, spaceBetween: 10 }
            }
        });

        // Ініціалізуємо ГОЛОВНИЙ слайдер
        var productMainSlider = new Swiper("#productMainImage", {
            loop: true, // <--- ДОДАНО: Зациклити
            spaceBetween: 10,
            navigation: {
                nextEl: ".swiper-single-product-next",
                prevEl: ".swiper-single-product-prev",
            },
            thumbs: {
                swiper: productThumbsSlider, // Зв'язуємо з мініатюрами
            },
        });

        // --- НОВА ЛОГІКА ДЛЯ LIGHTGALLERY (для сумісності з loop: true) ---

        // 1. Знаходимо прихований контейнер
        var $lightgalleryContainer = $('#lightgallery-hidden-container');
        if ($lightgalleryContainer.length) {
            
            // 2. Ініціалізуємо lightGallery на ньому і зберігаємо екземпляр
            // Ми використовуємо "dynamic" режим
            const lgInstance = lightGallery($lightgalleryContainer[0], {
                dynamic: true, // Кажемо, що елементи динамічні
                // Створюємо масив елементів для lightGallery з наших прихованих div
                dynamicEl: $lightgalleryContainer.children().map(function() {
                    return { 'src': $(this).data('src') };
                }).get(),
                download: false, // Вимкнути кнопку завантаження
                selector: 'div' 
            });

            // 3. Додаємо обробник кліку на ВИДИМИЙ Swiper
            productMainSlider.on('click', function (swiper, event) {
                // Перевіряємо, що клікнули саме на слайд
                if ($(event.target).closest('.swiper-slide').length) {
                    // swiper.realIndex дає нам *справжній* індекс слайда (без урахування дублікатів)
                    // Відкриваємо нашу "віртуальну" галерею на цьому індексі
                    lgInstance.openGallery(swiper.realIndex);
                }
            });
        }
    }

    // === 2. Слайдер "Додати до замовлення" ===
    if ($('.swiper-add-to-order-single').length) {
        var addToOrderSlider = new Swiper(".swiper-add-to-order-single", {
            loop: true, // <--- ДОДАНО: Зациклити
            slidesPerView: 4,
            spaceBetween: 20,
            navigation: {
                nextEl: ".swiper-add-to-order-single-next",
                prevEl: ".swiper-add-to-order-single-prev",
            },
            breakpoints: {
                0: { slidesPerView: 2, spaceBetween: 15 },
                768: { slidesPerView: 3, spaceBetween: 20 },
                992: { slidesPerView: 4, spaceBetween: 20 }
            }
        });
    }

});