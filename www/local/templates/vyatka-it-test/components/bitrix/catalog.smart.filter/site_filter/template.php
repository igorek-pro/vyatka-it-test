<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Iblock\SectionPropertyTable;

$this->setFrameMode(true);
$items = array_filter(
    $arResult['ITEMS'] ?? [],
    static fn (array $item): bool => !empty($item['VALUES'])
);
$priceMin = (int)($arResult['FILTER_PRICE_MIN'] ?? 0);
$priceMax = (int)($arResult['FILTER_PRICE_MAX'] ?? 0);
$requestPriceFrom = filter_var($_GET['price_from'] ?? null, FILTER_VALIDATE_INT);
$requestPriceTo = filter_var($_GET['price_to'] ?? null, FILTER_VALIDATE_INT);
$priceFrom = $requestPriceFrom !== false && $requestPriceFrom !== null ? (int)$requestPriceFrom : $priceMin;
$priceTo = $requestPriceTo !== false && $requestPriceTo !== null ? (int)$requestPriceTo : $priceMax;
$priceFrom = $priceMin > 0 ? max($priceMin, min($priceFrom, $priceMax)) : 0;
$priceTo = $priceMin > 0 ? max($priceFrom, min($priceTo, $priceMax)) : 0;
$priceRange = max(0, $priceMax - $priceMin);
$formatFilterValue = static function (mixed $value): string {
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
<form id="catalog-smart-filter" class="catalog-filter" name="<?= htmlspecialcharsbx((string)$arResult['FILTER_NAME']) ?>_form" action="<?= htmlspecialcharsbx((string)$arResult['FORM_ACTION']) ?>" method="get" data-catalog-filter>
    <input type="hidden" name="set_filter" value="Y">
    <?php foreach ($arResult['HIDDEN'] ?? [] as $hidden): ?>
        <input type="hidden" name="<?= htmlspecialcharsbx((string)$hidden['CONTROL_NAME']) ?>" value="<?= htmlspecialcharsbx((string)$hidden['HTML_VALUE']) ?>">
    <?php endforeach; ?>

    <div class="catalog-filter__mobile-header">
        <strong>Фильтр</strong>
        <button class="catalog-filter__close" type="button" aria-label="Закрыть фильтр" data-catalog-filter-close></button>
    </div>

    <div class="catalog-filter__content">
    <?php if ($priceMin > 0 && $priceMax > 0): ?>
    <fieldset
        class="catalog-filter__group catalog-filter__group--price"
        data-price-range
        data-price-min="<?= $priceMin ?>"
        data-price-max="<?= $priceMax ?>"
    >
        <legend class="catalog-filter__legend">Цена, ₽</legend>
        <div class="catalog-filter__price-fields">
            <label class="catalog-filter__input-wrap">
                <span class="visually-hidden">Минимальная цена</span>
                <input class="catalog-filter__input" type="number" name="price_from" value="<?= $requestPriceFrom !== false && $requestPriceFrom !== null ? $priceFrom : '' ?>" min="<?= $priceMin ?>" max="<?= $priceMax ?>" placeholder="<?= $priceMin ?>" inputmode="numeric" data-price-input="from">
            </label>
            <span aria-hidden="true">–</span>
            <label class="catalog-filter__input-wrap">
                <span class="visually-hidden">Максимальная цена</span>
                <input class="catalog-filter__input" type="number" name="price_to" value="<?= $requestPriceTo !== false && $requestPriceTo !== null ? $priceTo : '' ?>" min="<?= $priceMin ?>" max="<?= $priceMax ?>" placeholder="<?= $priceMax ?>" inputmode="numeric" data-price-input="to">
            </label>
        </div>
        <?php if ($priceRange > 0): ?>
            <div class="catalog-filter__range" data-price-track>
                <span class="catalog-filter__range-fill" aria-hidden="true"></span>
                <input class="catalog-filter__range-input" type="range" min="<?= $priceMin ?>" max="<?= $priceMax ?>" value="<?= $priceFrom ?>" aria-label="Минимальная цена" data-price-slider="from">
                <input class="catalog-filter__range-input" type="range" min="<?= $priceMin ?>" max="<?= $priceMax ?>" value="<?= $priceTo ?>" aria-label="Максимальная цена" data-price-slider="to">
            </div>
        <?php endif; ?>
    </fieldset>
    <?php endif; ?>

    <?php foreach ($items as $item): ?>
        <?php
        $isPrice = isset($item['PRICE']);
        $displayType = (string)($item['DISPLAY_TYPE'] ?? '');
        $isRadio = $displayType === SectionPropertyTable::RADIO_BUTTONS || $displayType === SectionPropertyTable::DROPDOWN || $displayType === SectionPropertyTable::DROPDOWN_WITH_PICTURES_AND_LABELS;
        if ($isPrice) {
            continue;
        }
        ?>
        <details class="catalog-filter__group" <?= ($item['DISPLAY_EXPANDED'] ?? 'N') === 'Y' ? 'open' : '' ?>>
            <summary class="catalog-filter__legend"><?= htmlspecialcharsbx((string)$item['NAME']) ?></summary>
            <div class="catalog-filter__options">
                <?php foreach (array_values($item['VALUES']) as $valueIndex => $value): ?>
                    <?php if (empty($value['CONTROL_NAME'])) { continue; } ?>
                    <label class="catalog-filter__option<?= $valueIndex >= 8 ? ' is-filter-hidden' : '' ?>" data-filter-option>
                        <input
                            type="<?= $isRadio ? 'radio' : 'checkbox' ?>"
                            name="<?= htmlspecialcharsbx((string)$value['CONTROL_NAME']) ?>"
                            value="<?= htmlspecialcharsbx((string)$value['HTML_VALUE']) ?>"
                            <?= ($value['CHECKED'] ?? false) ? 'checked' : '' ?>
                        >
                        <span><?= $formatFilterValue($value['VALUE']) ?></span>
                    </label>
                <?php endforeach; ?>
                <?php if (count($item['VALUES']) > 8): ?>
                    <button class="catalog-filter__show-more" type="button" data-filter-show-more>Показать все</button>
                <?php endif; ?>
            </div>
        </details>
    <?php endforeach; ?>

    </div>

    <div class="catalog-filter__footer">
        <button class="button button--primary catalog-filter__submit" type="submit">Применить</button>
    </div>
</form>
