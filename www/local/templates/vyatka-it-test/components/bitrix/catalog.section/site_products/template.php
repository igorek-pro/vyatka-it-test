<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$this->setFrameMode(true);
$currency = '₽';
?>
<?php if (empty($arResult['ITEMS'])): ?>
    <p class="empty-state">В этой категории пока нет товаров.</p>
<?php else: ?>
    <div class="catalog-product-grid">
        <?php foreach ($arResult['ITEMS'] as $item): ?>
            <?php
            $this->AddEditAction(
                $item['ID'],
                $item['EDIT_LINK'] ?? '',
                CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_EDIT')
            );
            $title = htmlspecialcharsbx((string)$item['NAME']);
            $detailUrl = htmlspecialcharsbx((string)$item['DETAIL_PAGE_URL']);
            $picture = $item['PREVIEW_PICTURE'] ?: $item['DETAIL_PICTURE'] ?: null;
            $basePrice = $item['PRICES']['BASE'] ?? $item['PRICES']['base'] ?? [];
            $price = $item['MIN_PRICE']['PRINT_DISCOUNT_VALUE']
                ?? $item['MIN_PRICE']['PRINT_VALUE']
                ?? $basePrice['PRINT_DISCOUNT_VALUE']
                ?? $basePrice['PRINT_VALUE']
                ?? '';
            $oldPrice = $item['MIN_PRICE']['PRINT_VALUE']
                ?? $basePrice['PRINT_VALUE']
                ?? '';
            $hasOldPrice = $oldPrice !== '' && $oldPrice !== $price;
            $isNew = !empty($item['PROPERTIES']['NEWPRODUCT']['VALUE_ENUM']) || !empty($item['PROPERTIES']['NEWPRODUCT']['VALUE']);
            ?>
            <article class="catalog-product-card" id="<?= $this->GetEditAreaId($item['ID']) ?>" data-product-card data-product-id="<?= (int)$item['ID'] ?>">
                <a class="catalog-product-card__media" href="<?= $detailUrl ?>" aria-label="<?= $title ?>">
                    <?php if ($isNew): ?><span class="catalog-product-card__badge">NEW</span><?php endif; ?>
                    <?php if (is_array($picture) && !empty($picture['SRC'])): ?>
                        <img src="<?= htmlspecialcharsbx((string)$picture['SRC']) ?>" width="286" height="288" loading="lazy" alt="<?= $title ?>">
                    <?php endif; ?>
                </a>
                <div class="catalog-product-card__body">
                    <?php if ((float)($item['CATALOG_QUANTITY'] ?? 0) > 0): ?>
                        <span class="catalog-product-card__availability">В наличии</span>
                    <?php endif; ?>
                    <a class="catalog-product-card__title" href="<?= $detailUrl ?>"><?= $title ?></a>
                    <div class="catalog-product-card__price">
                        <strong><?= htmlspecialcharsbx((string)$price) ?></strong>
                        <?php if ($hasOldPrice): ?><del><?= htmlspecialcharsbx((string)$oldPrice) ?></del><?php endif; ?>
                    </div>
                    <div class="catalog-product-card__actions">
                        <div class="catalog-quantity" aria-label="Количество">
                            <button type="button" aria-label="Уменьшить количество" data-quantity-minus>−</button>
                            <output>1</output>
                            <button type="button" aria-label="Увеличить количество" data-quantity-plus>+</button>
                        </div>
                        <button
                            class="button button--dark catalog-product-card__cart"
                            type="button"
                            data-cart-add
                            data-cart-endpoint="<?= SITE_DIR ?>local/ajax/catalog_add_to_basket.php"
                        >
                            <img src="<?= SITE_TEMPLATE_PATH ?>/assets/icons/top-products-cart.svg" width="22" height="20" alt="">
                            <span>В корзину</span>
                        </button>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
