<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

$iconPath = SITE_TEMPLATE_PATH . '/assets/icons/';

?>
<script id="basket-item-template" type="text/html">
    <tr class="site-basket-item" id="basket-item-{{ID}}" data-entity="basket-item" data-id="{{ID}}">
        <td>
            <article class="site-basket-card" id="basket-item-height-aligner-{{ID}}">
                <div class="site-basket-card__product">
                    <div class="site-basket-card__media">
                        {{#DETAIL_PAGE_URL}}<a href="{{DETAIL_PAGE_URL}}" tabindex="-1">{{/DETAIL_PAGE_URL}}
                        {{#IMAGE_URL}}
                            <img
                                class="site-basket-card__image"
                                src="{{{IMAGE_URL}}}"
                                width="160"
                                height="120"
                                alt=""
                            >
                        {{/IMAGE_URL}}
                        {{#DETAIL_PAGE_URL}}</a>{{/DETAIL_PAGE_URL}}
                    </div>

                    <div class="site-basket-card__info">
                        <h2 class="site-basket-card__name">
                            {{#DETAIL_PAGE_URL}}<a href="{{DETAIL_PAGE_URL}}">{{/DETAIL_PAGE_URL}}
                            <span data-entity="basket-item-name">{{NAME}}</span>
                            {{#DETAIL_PAGE_URL}}</a>{{/DETAIL_PAGE_URL}}
                        </h2>
                        {{#HAS_ARTICLE}}
                            <p class="site-basket-card__article">
                                <?= Loc::getMessage('SITE_BASKET_ARTICLE') ?> {{ARTICLE}}
                            </p>
                        {{/HAS_ARTICLE}}
                    </div>
                </div>

                <div class="site-basket-card__price">
                    {{#SHOW_DISCOUNT_PRICE}}
                        <span class="site-basket-card__old-price" id="basket-item-sum-price-old-{{ID}}">
                            {{{SUM_FULL_PRICE_FORMATED}}}
                        </span>
                    {{/SHOW_DISCOUNT_PRICE}}
                    <strong class="site-basket-card__current-price" id="basket-item-sum-price-{{ID}}">
                        {{{SUM_PRICE_FORMATED}}}
                    </strong>
                    <span class="visually-hidden" id="basket-item-price-{{ID}}">{{{PRICE_FORMATED}}}</span>
                </div>

                <div class="site-basket-card__actions">
                    <div class="site-basket-quantity" data-entity="basket-item-quantity-block">
                        <button
                            class="site-basket-quantity__button"
                            type="button"
                            data-entity="basket-item-quantity-minus"
                            aria-label="<?= Loc::getMessage('SITE_BASKET_QUANTITY_DECREASE') ?>"
                        >
                            <img
                                class="site-basket-quantity__icon site-basket-quantity__icon--desktop"
                                src="<?= $iconPath ?>cart-quantity-minus.svg"
                                width="18"
                                height="2"
                                alt=""
                            >
                            <img
                                class="site-basket-quantity__icon site-basket-quantity__icon--mobile"
                                src="<?= $iconPath ?>cart-quantity-minus-mobile.svg"
                                width="15"
                                height="2"
                                alt=""
                            >
                        </button>
                        <label class="visually-hidden" for="basket-item-quantity-{{ID}}">
                            <?= Loc::getMessage('SITE_BASKET_QUANTITY') ?> {{NAME}}
                        </label>
                        <input
                            class="site-basket-quantity__input"
                            id="basket-item-quantity-{{ID}}"
                            type="text"
                            inputmode="decimal"
                            value="{{QUANTITY}}"
                            data-value="{{QUANTITY}}"
                            data-entity="basket-item-quantity-field"
                        >
                        <button
                            class="site-basket-quantity__button"
                            type="button"
                            data-entity="basket-item-quantity-plus"
                            aria-label="<?= Loc::getMessage('SITE_BASKET_QUANTITY_INCREASE') ?>"
                        >
                            <img
                                class="site-basket-quantity__icon site-basket-quantity__icon--desktop"
                                src="<?= $iconPath ?>cart-quantity-plus.svg"
                                width="18"
                                height="18"
                                alt=""
                            >
                            <img
                                class="site-basket-quantity__icon site-basket-quantity__icon--mobile"
                                src="<?= $iconPath ?>cart-quantity-plus-mobile.svg"
                                width="15"
                                height="15"
                                alt=""
                            >
                        </button>
                    </div>

                    <button
                        class="site-basket-card__remove"
                        type="button"
                        data-entity="basket-item-delete"
                        aria-label="<?= Loc::getMessage('SITE_BASKET_REMOVE') ?> {{NAME}}"
                    >
                        <img src="<?= $iconPath ?>cart-remove.svg" width="18" height="20" alt="">
                    </button>
                </div>

                {{#WARNINGS.length}}
                    <div class="site-basket-card__warnings" data-entity="basket-item-warning-node">
                        {{#WARNINGS}}
                            <p data-entity="basket-item-warning-text">{{{.}}}</p>
                        {{/WARNINGS}}
                    </div>
                {{/WARNINGS.length}}

                {{#SHOW_LOADING}}
                    <div class="site-basket-card__loading" aria-hidden="true"></div>
                {{/SHOW_LOADING}}
            </article>
        </td>
    </tr>
</script>
