<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$coreMutator = $_SERVER['DOCUMENT_ROOT']
    . '/bitrix/components/bitrix/sale.basket.basket/templates/bootstrap_v4/mutator.php';

require $coreMutator;

foreach ($result['BASKET_ITEM_RENDER_DATA'] as &$item) {
    $article = '';

    foreach ($item['PROPS_ALL'] as $property) {
        if (($property['CODE'] ?? '') === 'PRODUCT.XML_ID') {
            $article = trim((string)($property['VALUE'] ?? ''));
            break;
        }
    }

    $item['ARTICLE'] = $article;
    $item['HAS_ARTICLE'] = $article !== '';
}
unset($item);

$itemsCount = 0;

foreach ($result['BASKET_ITEM_RENDER_DATA'] as $item) {
    if (!$item['NOT_AVAILABLE'] && !$item['DELAYED']) {
        $itemsCount += (int)$item['QUANTITY'];
    }
}

$discount = (float)($result['DISCOUNT_PRICE_ALL'] ?? 0);
$currency = (string)($result['CURRENCY'] ?? '');

$result['TOTAL_RENDER_DATA']['ITEMS_COUNT'] = $itemsCount;
$result['TOTAL_RENDER_DATA']['FULL_PRICE_FORMATED'] = (string)($result['PRICE_WITHOUT_DISCOUNT'] ?? '');
$result['TOTAL_RENDER_DATA']['DISCOUNT_AMOUNT_FORMATED'] = $discount > 0
    ? (string)($result['DISCOUNT_PRICE_FORMATED'] ?? '')
    : \CCurrencyLang::CurrencyFormat(0, $currency, true);
