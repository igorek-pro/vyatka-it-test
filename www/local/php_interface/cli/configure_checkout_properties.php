<?php
declare(strict_types=1);

$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__, 3);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

use Bitrix\Main\Loader;
use Bitrix\Sale\Internals\OrderPropsTable;

if (!Loader::includeModule('sale')) {
    fwrite(STDERR, "Sale module is not available\n");
    exit(1);
}

$location = OrderPropsTable::getList([
    'select' => ['ID'],
    'filter' => [
        '=CODE' => 'LOCATION',
        '=ENTITY_TYPE' => 'ORDER',
    ],
    'limit' => 1,
])->fetch();

if (!$location) {
    fwrite(STDERR, "Order location property was not found\n");
    exit(1);
}

$result = OrderPropsTable::update((int)$location['ID'], [
    'REQUIRED' => 'N',
    'DEFAULT_VALUE' => '0000073738',
]);

if (!$result->isSuccess()) {
    fwrite(STDERR, implode("\n", $result->getErrorMessages()) . "\n");
    exit(1);
}

echo "Order location property configured: {$location['ID']}\n";
