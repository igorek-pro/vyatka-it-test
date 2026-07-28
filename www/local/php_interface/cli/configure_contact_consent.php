<?php
declare(strict_types=1);

$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__, 3);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/site_config.php';

use Bitrix\Main\Loader;
use Bitrix\Main\UserConsent\Agreement;
use Bitrix\Main\UserConsent\Internals\AgreementTable;

if (!Loader::includeModule('main')) {
    fwrite(STDERR, "Main module is not available\n");
    exit(1);
}

$agreementText = <<<'HTML'
<p>Настоящим пользователь сайта подтверждает согласие на обработку персональных данных, указанных при отправке формы обратной связи.</p>
<h2>Состав данных</h2>
<p>Обрабатываются имя, адрес электронной почты, текст обращения, приложенные к обращению файлы, а также технические данные, необходимые для защиты формы и обработки запроса.</p>
<h2>Цель обработки</h2>
<p>Данные используются для приема обращения, подготовки ответа, обратной связи с пользователем и учета факта получения согласия.</p>
<h2>Действия с данными</h2>
<p>Согласие распространяется на сбор, запись, систематизацию, хранение, уточнение, использование, передачу внутри организации, блокирование, удаление и уничтожение персональных данных.</p>
<h2>Срок действия</h2>
<p>Согласие действует до достижения цели обработки или до его отзыва пользователем. Отзыв можно направить через контактные данные, опубликованные на сайте.</p>
HTML;

$fields = [
    'CODE' => VYATKA_IT_CONTACT_CONSENT_CODE,
    'ACTIVE' => 'Y',
    'NAME' => 'Согласие на обработку персональных данных',
    'TYPE' => Agreement::TYPE_CUSTOM,
    'LANGUAGE_ID' => 'ru',
    'AGREEMENT_TEXT' => $agreementText,
    'LABEL_TEXT' => 'Даю %согласие на обработку персональных данных%',
    'USE_URL' => 'Y',
    'URL' => VYATKA_IT_CONTACT_CONSENT_URL,
    'IS_AGREEMENT_TEXT_HTML' => 'Y',
];

$existing = AgreementTable::getList([
    'select' => ['ID'],
    'filter' => ['=CODE' => VYATKA_IT_CONTACT_CONSENT_CODE],
    'limit' => 1,
])->fetch();

if ($existing) {
    $result = AgreementTable::update((int)$existing['ID'], $fields);
    $id = (int)$existing['ID'];
    $action = 'updated';
} else {
    $result = AgreementTable::add($fields);
    $id = (int)$result->getId();
    $action = 'created';
}

if (!$result->isSuccess()) {
    fwrite(STDERR, implode("\n", $result->getErrorMessages()) . "\n");
    exit(1);
}

echo "Agreement {$action}: {$id}\n";
