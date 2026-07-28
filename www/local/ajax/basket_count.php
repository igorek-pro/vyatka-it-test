<?php
declare(strict_types=1);

use Bitrix\Main\Loader;
use Bitrix\Sale\Basket;
use Bitrix\Sale\Fuser;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

if (!Loader::includeModule('sale')) {
    http_response_code(503);
    echo json_encode(['status' => 'error'], JSON_UNESCAPED_UNICODE);
    exit;
}

$basket = Basket::loadItemsForFUser(Fuser::getId(), SITE_ID);
$count = 0;

foreach ($basket as $basketItem) {
    $count += (int)$basketItem->getQuantity();
}

echo json_encode([
    'status' => 'success',
    'basket_count' => $count,
], JSON_UNESCAPED_UNICODE);
