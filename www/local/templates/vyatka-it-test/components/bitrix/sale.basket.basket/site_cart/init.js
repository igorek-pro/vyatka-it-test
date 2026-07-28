(function () {
    'use strict';

    const initialize = () => {
        const configNode = document.getElementById('site-basket-config');

        if (!configNode || typeof BX === 'undefined' || !BX.Sale?.BasketComponent) {
            return;
        }

        const config = JSON.parse(configNode.textContent);
        let initialized = false;
        const overlay = document.getElementById('basket-items-list-overlay');
        const emptyFilter = document.getElementById('basket-item-list-empty-result');

        if (overlay) {
            overlay.style.display = 'none';
        }

        if (emptyFilter) {
            emptyFilter.style.display = 'none';
        }

        BX.message(config.messages || {});

        if (config.currencies?.length && BX.Currency) {
            BX.Currency.setCurrencies(config.currencies);
        }

        BX.addCustomEvent('OnBasketChange', () => {
            if (
                initialized
                && Number(BX.Sale.BasketComponent.result?.BASKET_ITEMS_COUNT) === 0
            ) {
                window.location.reload();
            }
        });

        BX.Sale.BasketComponent.init(config.component);
        initialized = true;
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize, {once: true});
    } else {
        initialize();
    }
})();
