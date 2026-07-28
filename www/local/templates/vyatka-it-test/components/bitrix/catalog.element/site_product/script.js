(function () {
    'use strict';

    const initProductPage = () => {
        const page = document.querySelector('[data-product-page]');

        if (!page) {
            return;
        }

        const images = Array.from(page.querySelectorAll('[data-product-gallery-image]'));
        const dots = Array.from(page.querySelectorAll('[data-product-gallery-dot]'));
        let activeImage = 0;

        const showImage = (index) => {
            if (images.length === 0) {
                return;
            }

            activeImage = (index + images.length) % images.length;
            images.forEach((image, imageIndex) => image.classList.toggle('is-active', imageIndex === activeImage));
            dots.forEach((dot, dotIndex) => {
                const isActive = dotIndex === activeImage;
                dot.classList.toggle('is-active', isActive);
                dot.setAttribute('aria-selected', String(isActive));
            });
        };

        page.querySelector('[data-product-gallery-prev]')?.addEventListener('click', () => showImage(activeImage - 1));
        page.querySelector('[data-product-gallery-next]')?.addEventListener('click', () => showImage(activeImage + 1));
        dots.forEach((dot) => dot.addEventListener('click', () => showImage(Number(dot.dataset.productGalleryDot))));

        page.querySelector('[data-product-favorite]')?.addEventListener('click', (event) => {
            const button = event.currentTarget;
            const isPressed = button.getAttribute('aria-pressed') === 'true';
            button.setAttribute('aria-pressed', String(!isPressed));
            button.setAttribute('aria-label', isPressed ? 'Добавить в избранное' : 'Удалить из избранного');
        });

        const tabs = Array.from(page.querySelectorAll('[data-product-tab]'));
        const panels = Array.from(page.querySelectorAll('[data-product-panel]'));

        tabs.forEach((tab) => tab.addEventListener('click', () => {
            const name = tab.dataset.productTab;
            tabs.forEach((item) => {
                const isActive = item === tab;
                item.classList.toggle('is-active', isActive);
                item.setAttribute('aria-selected', String(isActive));
            });
            panels.forEach((panel) => panel.classList.toggle('is-active', panel.dataset.productPanel === name));
        }));
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initProductPage, {once: true});
    } else {
        initProductPage();
    }
})();
