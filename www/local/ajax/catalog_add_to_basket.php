<?php
declare(strict_types=1);

use Bitrix\Catalog\Product\Basket as CatalogBasket;
use Bitrix\Main\Loader;
use Bitrix\Sale\Basket;
use Bitrix\Sale\Fuser;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

header('Content-Type: application/json; charset=UTF-8');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !check_bitrix_sessid()) {
        throw new RuntimeException('Некорректный запрос.');
    }

    if (!Loader::includeModule('catalog') || !Loader::includeModule('sale')) {
        throw new RuntimeException('Модули магазина недоступны.');
    }

    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

    if (!$productId || !$quantity || $quantity < 1 || $quantity > 99) {
        throw new RuntimeException('Некорректные параметры товара.');
    }

    $result = CatalogBasket::addProduct([
        'PRODUCT_ID' => $productId,
        'QUANTITY' => (float)$quantity,
    ]);

    if (!$result->isSuccess()) {
        throw new RuntimeException(implode(' ', $result->getErrorMessages()));
    }

    $basket = Basket::loadItemsForFUser(Fuser::getId(), SITE_ID);
    $basketCount = 0;

    foreach ($basket as $basketItem) {
        $basketCount += (int)$basketItem->getQuantity();
    }

    echo json_encode([
        'status' => 'success',
        'basket_url' => SITE_DIR . 'personal/cart/',
        'basket_count' => $basketCount,
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $exception) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => $exception->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
}
