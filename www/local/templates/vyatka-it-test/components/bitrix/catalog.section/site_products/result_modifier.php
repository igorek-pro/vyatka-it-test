<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Catalog\PriceTable;
use Bitrix\Main\Loader;

if (empty($arResult['ITEMS'])) {
    return;
}

if (!Loader::includeModule('catalog')) {
    return;
}

foreach ($arResult['ITEMS'] as &$item) {
    if (!empty($item['MIN_PRICE']['PRINT_DISCOUNT_VALUE'])) {
        continue;
    }

    $price = PriceTable::getList([
        'select' => ['PRICE', 'CURRENCY'],
        'filter' => [
            '=PRODUCT_ID' => (int)$item['ID'],
            '=CATALOG_GROUP_ID' => 1,
        ],
        'limit' => 1,
    ])->fetch();

    if (!is_array($price)) {
        continue;
    }

    $value = (float)$price['PRICE'];
    $formatted = number_format($value, 0, '.', ' ') . ' ' . ($price['CURRENCY'] === 'RUB' ? '₽' : (string)$price['CURRENCY']);

    $item['MIN_PRICE'] = [
        'VALUE' => $value,
        'DISCOUNT_VALUE' => $value,
        'PRINT_VALUE' => $formatted,
        'PRINT_DISCOUNT_VALUE' => $formatted,
    ];
    $item['PRICES']['BASE'] = $item['MIN_PRICE'];
}
unset($item);
