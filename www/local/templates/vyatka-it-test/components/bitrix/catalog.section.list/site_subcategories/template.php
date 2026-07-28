<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$this->setFrameMode(true);
?>
<?php if (!empty($arResult['SECTIONS'])): ?>
    <nav class="catalog-subcategories" aria-label="Подкатегории">
        <ul class="catalog-subcategories__list">
            <?php foreach ($arResult['SECTIONS'] as $section): ?>
                <li class="catalog-subcategories__item">
                    <a class="catalog-subcategories__link" href="<?= htmlspecialcharsbx((string)$section['SECTION_PAGE_URL']) ?>">
                        <span class="catalog-subcategories__media" aria-hidden="true">
                            <?php if (!empty($section['PICTURE']['SRC'])): ?>
                                <img src="<?= htmlspecialcharsbx((string)$section['PICTURE']['SRC']) ?>" width="64" height="64" loading="lazy" alt="">
                            <?php endif; ?>
                        </span>
                        <span class="catalog-subcategories__content">
                            <span class="catalog-subcategories__title"><?= htmlspecialcharsbx((string)$section['NAME']) ?></span>
                            <span class="catalog-subcategories__count"><?= (int)$section['ELEMENT_CNT'] ?> <?= ((int)$section['ELEMENT_CNT'] === 1 ? 'товар' : 'товаров') ?></span>
                        </span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
<?php endif; ?>
