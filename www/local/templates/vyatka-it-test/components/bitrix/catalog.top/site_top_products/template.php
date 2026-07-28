<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$this->setFrameMode(true);
?>
<?php if (empty($arResult['ITEMS'])): ?>
    <p class="empty-state">Товары пока не добавлены.</p>
<?php else: ?>
    <div class="home-products__viewport" data-slider-viewport>
        <div class="home-products__track" data-slider-track>
            <?php foreach ($arResult['ITEMS'] as $item): ?>
                <?php
                $title = htmlspecialcharsbx((string)$item['NAME']);
                $detailUrl = htmlspecialcharsbx((string)$item['DETAIL_PAGE_URL']);
                $picture = $item['PREVIEW_PICTURE'] ?: $item['DETAIL_PICTURE'] ?: null;
                $basePrice = $item['PRICES']['BASE'] ?? $item['PRICES']['base'] ?? [];
                $price = $item['MIN_PRICE']['PRINT_DISCOUNT_VALUE']
                    ?? $item['MIN_PRICE']['PRINT_VALUE']
                    ?? $basePrice['PRINT_DISCOUNT_VALUE']
                    ?? $basePrice['PRINT_VALUE']
                    ?? '';
                $oldPrice = $item['MIN_PRICE']['PRINT_VALUE'] ?? $basePrice['PRINT_VALUE'] ?? '';
                $hasOldPrice = $oldPrice !== '' && $oldPrice !== $price;
                $isNew = !empty($item['PROPERTIES']['NEWPRODUCT']['VALUE_ENUM']) || !empty($item['PROPERTIES']['NEWPRODUCT']['VALUE']);
                ?>
                <article class="home-product-card" data-product-card data-product-id="<?= (int)$item['ID'] ?>">
                    <div class="home-product-card__content">
                        <a class="home-product-card__media" href="<?= $detailUrl ?>" aria-label="<?= $title ?>">
                            <?php if ($isNew): ?><span class="home-product-card__badge">new</span><?php endif; ?>
                            <?php if (is_array($picture) && !empty($picture['SRC'])): ?>
                                <img src="<?= htmlspecialcharsbx((string)$picture['SRC']) ?>" width="286" height="215" loading="lazy" alt="<?= $title ?>">
                            <?php endif; ?>
                        </a>
                        <div class="home-product-card__info">
                            <?php if ((float)($item['CATALOG_QUANTITY'] ?? 0) > 0): ?>
                                <span class="home-product-card__availability">В наличии</span>
                            <?php endif; ?>
                            <a class="home-product-card__title" href="<?= $detailUrl ?>"><?= $title ?></a>
                            <div class="home-product-card__price">
                                <strong><?= htmlspecialcharsbx((string)$price) ?></strong>
                                <?php if ($hasOldPrice): ?><del><?= htmlspecialcharsbx((string)$oldPrice) ?></del><?php endif; ?>
                            </div>
                            <div class="home-product-card__actions">
                                <div class="home-product-card__quantity" aria-label="Количество">
                                    <button type="button" aria-label="Уменьшить количество" data-quantity-minus>
                                        <img src="<?= SITE_TEMPLATE_PATH ?>/assets/icons/top-products-minus.svg" width="18" height="2" alt="">
                                    </button>
                                    <output>1</output>
                                    <button type="button" aria-label="Увеличить количество" data-quantity-plus>
                                        <img src="<?= SITE_TEMPLATE_PATH ?>/assets/icons/top-products-plus.svg" width="18" height="18" alt="">
                                    </button>
                                </div>
                                <button
                                    class="home-product-card__cart"
                                    type="button"
                                    data-cart-add
                                    data-cart-endpoint="<?= SITE_DIR ?>local/ajax/catalog_add_to_basket.php"
                                >
                                    <img src="<?= SITE_TEMPLATE_PATH ?>/assets/icons/top-products-cart.svg" width="22" height="20" alt="">
                                    <span>В корзину</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
