<?php
declare(strict_types=1);

$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__, 3);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

use Bitrix\Main\Loader;

if (!Loader::includeModule('form')) {
    fwrite(STDERR, "Form module is not available\n");
    exit(1);
}

$form = CForm::GetBySID('REQUESTS')->Fetch();

if (!$form) {
    fwrite(STDERR, "Web form REQUESTS was not found\n");
    exit(1);
}

$statusId = (int)CFormStatus::GetDefault((int)$form['ID']);

if ($statusId <= 0) {
    $statusId = (int)CFormStatus::Set([
        'FORM_ID' => (int)$form['ID'],
        'ACTIVE' => 'Y',
        'DEFAULT_VALUE' => 'Y',
        'C_SORT' => 100,
        'TITLE' => 'Новое обращение',
        'DESCRIPTION' => 'Обращение, полученное с сайта.',
    ], false, 'N');
}

if ($statusId <= 0) {
    fwrite(STDERR, trim(strip_tags((string)$GLOBALS['strError'])) . "\n");
    exit(1);
}

echo "Requests form default status configured: {$statusId}\n";
