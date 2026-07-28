<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

?>
<script id="basket-total-template" type="text/html">
    <div class="site-basket-total" data-entity="basket-checkout-aligner">
        <dl class="site-basket-total__rows">
            <div class="site-basket-total__row">
                <dt>
                    <span class="site-basket-total__desktop-label">
                        <?= Loc::getMessage('SITE_BASKET_ITEMS_DESKTOP') ?>
                    </span>
                    <span class="site-basket-total__mobile-label">
                        <?= Loc::getMessage('SITE_BASKET_ITEMS_MOBILE') ?>
                    </span>
                </dt>
                <span class="site-basket-total__line" aria-hidden="true"></span>
                <dd>{{ITEMS_COUNT}}</dd>
            </div>
            <div class="site-basket-total__row">
                <dt><?= Loc::getMessage('SITE_BASKET_SUM') ?></dt>
                <span class="site-basket-total__line" aria-hidden="true"></span>
                <dd>{{{FULL_PRICE_FORMATED}}}</dd>
            </div>
            <div class="site-basket-total__row">
                <dt><?= Loc::getMessage('SITE_BASKET_DISCOUNT') ?></dt>
                <span class="site-basket-total__line" aria-hidden="true"></span>
                <dd>− {{{DISCOUNT_AMOUNT_FORMATED}}}</dd>
            </div>
            <div class="site-basket-total__row site-basket-total__row--total">
                <dt><?= Loc::getMessage('SITE_BASKET_TOTAL') ?></dt>
                <span class="site-basket-total__line" aria-hidden="true"></span>
                <dd data-entity="basket-total-price" id="basket-total-price">{{{PRICE_FORMATED}}}</dd>
            </div>
        </dl>

        <button
            class="site-basket-total__checkout{{#DISABLE_CHECKOUT}} is-disabled{{/DISABLE_CHECKOUT}}"
            type="button"
            data-entity="basket-checkout-button"
            {{#DISABLE_CHECKOUT}}disabled{{/DISABLE_CHECKOUT}}
        >
            <?= Loc::getMessage('SITE_BASKET_CHECKOUT') ?>
        </button>
    </div>
</script>
