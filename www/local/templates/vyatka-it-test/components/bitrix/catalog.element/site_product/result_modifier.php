<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Catalog\PriceTable;
use Bitrix\Main\Loader;

$pictures = [];

foreach ((array)($arResult['MORE_PHOTO'] ?? []) as $picture) {
    if (is_array($picture) && !empty($picture['SRC'])) {
        $pictures[] = $picture;
    }
}

foreach (['DETAIL_PICTURE', 'PREVIEW_PICTURE'] as $pictureField) {
    $picture = $arResult[$pictureField] ?? null;

    if (is_array($picture) && !empty($picture['SRC'])) {
        $pictures[] = $picture;
    }
}

$uniquePictures = [];

foreach ($pictures as $picture) {
    $source = (string)$picture['SRC'];
    $uniquePictures[$source] = $picture;
}

$arResult['PRODUCT_GALLERY'] = array_values($uniquePictures);

$price = $arResult['ITEM_PRICES'][$arResult['ITEM_PRICE_SELECTED'] ?? -1] ?? null;
$printPrice = is_array($price)
    ? (string)($price['PRINT_RATIO_PRICE'] ?? $price['PRINT_PRICE'] ?? '')
    : '';

if ($printPrice !== '') {
    $arResult['PRODUCT_PRICE'] = $printPrice;
    $arResult['PRODUCT_OLD_PRICE'] = (float)($price['PERCENT'] ?? 0) > 0
        ? (string)($price['PRINT_RATIO_BASE_PRICE'] ?? $price['PRINT_BASE_PRICE'] ?? '')
        : '';

} else {
    $price = null;

    if (Loader::includeModule('catalog')) {
        $price = PriceTable::getList([
            'select' => ['PRICE', 'CURRENCY'],
            'filter' => [
                '=PRODUCT_ID' => (int)$arResult['ID'],
                '=CATALOG_GROUP_ID' => 1,
            ],
            'limit' => 1,
        ])->fetch();
    }

    if (is_array($price)) {
        $currency = (string)$price['CURRENCY'];
        $value = (float)$price['PRICE'];

        $arResult['PRODUCT_PRICE'] = number_format($value, 0, '.', ' ')
            . ' '
            . ($currency === 'RUB' ? '₽' : $currency);
        $arResult['PRODUCT_OLD_PRICE'] = '';
    } else {
        $arResult['PRODUCT_PRICE'] = '';
        $arResult['PRODUCT_OLD_PRICE'] = '';
    }
}

$arResult['PRODUCT_ARTICLE'] = trim((string)($arResult['XML_ID'] ?? ''));
$detailText = (string)($arResult['DETAIL_TEXT'] ?? '');
$previewText = (string)($arResult['PREVIEW_TEXT'] ?? '');

$arResult['PRODUCT_DESCRIPTION'] = trim($detailText !== '' ? $detailText : $previewText);
