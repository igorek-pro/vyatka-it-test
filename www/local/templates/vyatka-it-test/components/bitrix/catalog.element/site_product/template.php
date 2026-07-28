<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$this->setFrameMode(true);

$title = htmlspecialcharsbx((string)$arResult['NAME']);
$article = htmlspecialcharsbx((string)$arResult['PRODUCT_ARTICLE']);
$description = (string)$arResult['PRODUCT_DESCRIPTION'];
$price = (string)$arResult['PRODUCT_PRICE'];
$oldPrice = (string)($arResult['PRODUCT_OLD_PRICE'] ?? '');
$gallery = (array)$arResult['PRODUCT_GALLERY'];
$properties = array_filter(
    (array)($arResult['DISPLAY_PROPERTIES'] ?? []),
    static fn (array $property): bool => !in_array(
        (string)($property['CODE'] ?? ''),
        ['NEWPRODUCT', 'MORE_PHOTO'],
        true
    )
);
$isNew = !empty($arResult['PROPERTIES']['NEWPRODUCT']['VALUE_ENUM'])
    || !empty($arResult['PROPERTIES']['NEWPRODUCT']['VALUE']);
$isAvailable = (float)($arResult['CATALOG_QUANTITY'] ?? 0) > 0;
$detailsId = 'product-details-' . (int)$arResult['ID'];
$formatPropertyValue = static function (mixed $value): string {
    $decoded = (string)$value;

    for ($attempt = 0; $attempt < 3; $attempt++) {
        $nextValue = html_entity_decode($decoded, ENT_QUOTES | ENT_HTML5, SITE_CHARSET);

        if ($nextValue === $decoded) {
            break;
        }

        $decoded = $nextValue;
    }

    return htmlspecialcharsbx($decoded);
};
?>
<article class="product-page" data-product-page data-product-card data-product-id="<?= (int)$arResult['ID'] ?>">
    <div class="product-page__content">
        <section class="product-gallery" aria-label="Фотографии товара" data-product-gallery>
            <div class="product-gallery__stage">
                <?php if ($isNew): ?><span class="product-gallery__badge">NEW</span><?php endif; ?>
                <button class="product-gallery__favorite" type="button" aria-label="Добавить в избранное" aria-pressed="false" data-product-favorite>
                    <span aria-hidden="true">♡</span>
                </button>
                <?php foreach ($gallery as $index => $picture): ?>
                    <img
                        class="product-gallery__image<?= $index === 0 ? ' is-active' : '' ?>"
                        src="<?= htmlspecialcharsbx((string)$picture['SRC']) ?>"
                        width="774"
                        height="580"
                        alt="<?= $title ?>"
                        <?= $index === 0 ? '' : 'loading="lazy"' ?>
                        data-product-gallery-image
                    >
                <?php endforeach; ?>
                <?php if (count($gallery) > 1): ?>
                    <button class="product-gallery__arrow product-gallery__arrow--prev" type="button" aria-label="Предыдущее фото" data-product-gallery-prev>
                        <img src="<?= SITE_TEMPLATE_PATH ?>/assets/icons/top-products-arrow-left.svg" width="18" height="15" alt="">
                    </button>
                    <button class="product-gallery__arrow product-gallery__arrow--next" type="button" aria-label="Следующее фото" data-product-gallery-next>
                        <img src="<?= SITE_TEMPLATE_PATH ?>/assets/icons/top-products-arrow-right.svg" width="18" height="15" alt="">
                    </button>
                    <div class="product-gallery__dots" role="tablist" aria-label="Выбор фотографии">
                        <?php foreach ($gallery as $index => $picture): ?>
                            <button
                                class="product-gallery__dot<?= $index === 0 ? ' is-active' : '' ?>"
                                type="button"
                                role="tab"
                                aria-label="Фото <?= $index + 1 ?>"
                                aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"
                                data-product-gallery-dot="<?= $index ?>"
                            ></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section class="product-page__purchase" aria-labelledby="<?= $detailsId ?>">
            <div class="product-page__meta">
                <?php if ($article !== ''): ?><span>Арт: <?= $article ?></span><?php endif; ?>
                <?php if ($isAvailable): ?><span class="product-page__availability">● В наличии</span><?php endif; ?>
            </div>
            <h1 class="product-page__title" id="<?= $detailsId ?>"><?= $title ?></h1>
            <?php if ($description !== ''): ?>
                <div class="product-page__intro"><?= $description ?></div>
            <?php endif; ?>

            <?php if ($properties !== []): ?>
                <dl class="product-page__properties">
                    <?php foreach ($properties as $property): ?>
                        <div class="product-page__property">
                            <dt><?= htmlspecialcharsbx((string)$property['NAME']) ?></dt>
                            <dd><?= $formatPropertyValue($property['DISPLAY_VALUE']) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            <?php endif; ?>

            <?php if ($price !== ''): ?>
                <p class="product-page__price">
                    <?= $price ?>
                    <?php if ($oldPrice !== ''): ?><del><?= $oldPrice ?></del><?php endif; ?>
                </p>
            <?php endif; ?>

            <div class="product-page__actions">
                <div class="product-page__quantity" aria-label="Количество">
                    <button type="button" aria-label="Уменьшить количество" data-quantity-minus>−</button>
                    <output>1</output>
                    <button type="button" aria-label="Увеличить количество" data-quantity-plus>+</button>
                </div>
                <button class="product-page__add" type="button" data-cart-add data-cart-endpoint="<?= SITE_DIR ?>local/ajax/catalog_add_to_basket.php">
                    <img src="<?= SITE_TEMPLATE_PATH ?>/assets/icons/top-products-cart.svg" width="22" height="20" alt="">
                    <span>В корзину</span>
                </button>
            </div>
            <button class="product-page__one-click" type="button" data-modal-open="request-modal">Купить в 1 клик</button>
        </section>
    </div>

    <?php if ($description !== '' || $properties !== []): ?>
        <section class="product-tabs" data-product-tabs>
            <div class="product-tabs__list" role="tablist" aria-label="Информация о товаре">
                <?php if ($description !== ''): ?>
                    <button class="product-tabs__tab is-active" type="button" role="tab" aria-selected="true" data-product-tab="description">Описание</button>
                <?php endif; ?>
                <?php if ($properties !== []): ?>
                    <button class="product-tabs__tab<?= $description === '' ? ' is-active' : '' ?>" type="button" role="tab" aria-selected="<?= $description === '' ? 'true' : 'false' ?>" data-product-tab="properties">Характеристики</button>
                <?php endif; ?>
            </div>
            <?php if ($description !== ''): ?>
                <div class="product-tabs__panel is-active" data-product-panel="description"><?= $description ?></div>
            <?php endif; ?>
            <?php if ($properties !== []): ?>
                <dl class="product-tabs__panel<?= $description === '' ? ' is-active' : '' ?> product-tabs__properties" data-product-panel="properties">
                    <?php foreach ($properties as $property): ?>
                        <div><dt><?= htmlspecialcharsbx((string)$property['NAME']) ?></dt><dd><?= $formatPropertyValue($property['DISPLAY_VALUE']) ?></dd></div>
                    <?php endforeach; ?>
                </dl>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</article>
