<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Catalog\GroupTable;
use Bitrix\Catalog\PriceTable;
use Bitrix\Iblock\SectionTable;
use Bitrix\Main\Loader;

$sectionId = (int)($arParams['SECTION_ID'] ?? 0);

if ($sectionId <= 0 || !Loader::includeModule('catalog') || !Loader::includeModule('iblock')) {
    return;
}

$section = SectionTable::getList([
    'select' => ['IBLOCK_ID', 'LEFT_MARGIN', 'RIGHT_MARGIN'],
    'filter' => ['=ID' => $sectionId],
    'limit' => 1,
])->fetch();

if (!is_array($section)) {
    return;
}

$sectionIds = array_map(
    static fn (array $row): int => (int)$row['ID'],
    SectionTable::getList([
        'select' => ['ID'],
        'filter' => [
            '=IBLOCK_ID' => (int)$section['IBLOCK_ID'],
            '=GLOBAL_ACTIVE' => 'Y',
            '>=LEFT_MARGIN' => (int)$section['LEFT_MARGIN'],
            '<=RIGHT_MARGIN' => (int)$section['RIGHT_MARGIN'],
        ],
    ])->fetchAll()
);

if ($sectionIds === []) {
    return;
}

$priceGroupId = (int)(array_key_first((array)($arResult['PRICES'] ?? [])) ?? 0);

if ($priceGroupId <= 0) {
    $priceGroupId = (int)(GroupTable::getList([
        'select' => ['ID'],
        'filter' => ['=BASE' => 'Y'],
        'limit' => 1,
    ])->fetch()['ID'] ?? 0);
}

if ($priceGroupId <= 0) {
    return;
}

$prices = PriceTable::getList([
    'select' => ['PRICE', 'CURRENCY'],
    'filter' => [
        '=CATALOG_GROUP_ID' => $priceGroupId,
        '@ELEMENT.IBLOCK_SECTION_ID' => $sectionIds,
        '=ELEMENT.ACTIVE' => 'Y',
    ],
])->fetchAll();

if ($prices === []) {
    return;
}

$values = array_map(static fn (array $price): float => (float)$price['PRICE'], $prices);

$arResult['FILTER_PRICE_MIN'] = (int)floor(min($values));
$arResult['FILTER_PRICE_MAX'] = (int)ceil(max($values));
$arResult['FILTER_PRICE_CURRENCY'] = (string)($prices[0]['CURRENCY'] ?? 'RUB');
