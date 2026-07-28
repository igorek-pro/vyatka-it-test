<?php
declare(strict_types=1);

$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__, 3);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/site_config.php';

use Bitrix\Catalog\StoreTable;
use Bitrix\Main\Loader;

if (!Loader::includeModule('catalog')) {
    fwrite(STDERR, "Catalog module is not available\n");
    exit(1);
}

$fields = [
    'CODE' => VYATKA_IT_CONTACT_STORE_CODE,
    'ACTIVE' => 'Y',
    'IS_DEFAULT' => 'Y',
    'TITLE' => 'Основной магазин',
    'ADDRESS' => 'г. Москва, ул. 2-я Хуторская, д. 38',
    'GPS_N' => '55.805478',
    'GPS_S' => '37.569551',
    'PHONE' => '8 (495) 212 85 06',
    'SORT' => 100,
];

$existing = StoreTable::getList([
    'select' => ['ID'],
    'filter' => ['=CODE' => VYATKA_IT_CONTACT_STORE_CODE],
    'limit' => 1,
])->fetch();

if ($existing) {
    $result = StoreTable::update((int)$existing['ID'], $fields);
    $storeId = (int)$existing['ID'];
    $action = 'updated';
} else {
    $result = StoreTable::add($fields);
    $storeId = (int)$result->getId();
    $action = 'created';
}

if (!$result->isSuccess()) {
    fwrite(STDERR, implode("\n", $result->getErrorMessages()) . "\n");
    exit(1);
}

echo "Contact store {$action}: {$storeId}\n";
