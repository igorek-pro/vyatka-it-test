<?php
declare(strict_types=1);

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Event;
use Bitrix\Main\Loader;
use Bitrix\Main\UserConsent\Consent;
use Bitrix\Main\Web\Json;

/** @global CMain $APPLICATION */
/** @global CUser $USER */

$arResult['PARAMS_HASH'] = md5(serialize($arParams) . $this->GetTemplateName());

$arParams['USE_CAPTCHA'] = (($arParams['USE_CAPTCHA'] ?? 'Y') !== 'N' && !$USER->IsAuthorized()) ? 'Y' : 'N';
$arParams['EVENT_NAME'] = trim((string)($arParams['EVENT_NAME'] ?? ''));
$arParams['EMAIL_TO'] = trim((string)($arParams['EMAIL_TO'] ?? ''));
$arParams['OK_TEXT'] = trim((string)($arParams['OK_TEXT'] ?? ''));
$arParams['CONSENT_AGREEMENT_ID'] = (int)($arParams['CONSENT_AGREEMENT_ID'] ?? 0);
$arParams['CONSENT_INPUT_NAME'] = trim((string)($arParams['CONSENT_INPUT_NAME'] ?? 'contact_user_consent'));
$arParams['MAX_FILE_SIZE'] = (int)($arParams['MAX_FILE_SIZE'] ?? 52428800);
$arParams['MAX_FILE_COUNT'] = max(1, (int)($arParams['MAX_FILE_COUNT'] ?? 5));
$arParams['WEB_FORM_SID'] = trim((string)($arParams['WEB_FORM_SID'] ?? 'REQUESTS'));
$arParams['FORM_SOURCE'] = trim((string)($arParams['FORM_SOURCE'] ?? 'Форма обратной связи'));
$arParams['REQUIRED_FIELDS'] = is_array($arParams['REQUIRED_FIELDS'] ?? null)
    ? array_map('strtoupper', $arParams['REQUIRED_FIELDS'])
    : [];
$arParams['ALLOWED_EXTENSIONS'] = is_array($arParams['ALLOWED_EXTENSIONS'] ?? null)
    ? array_map('mb_strtolower', $arParams['ALLOWED_EXTENSIONS'])
    : ['docx', 'txt', 'pdf', 'xlsx'];

if ($arParams['EVENT_NAME'] === '') {
    $arParams['EVENT_NAME'] = 'FEEDBACK_FORM';
}

if ($arParams['EMAIL_TO'] === '') {
    $arParams['EMAIL_TO'] = COption::GetOptionString('main', 'email_from');
}

if ($arParams['OK_TEXT'] === '') {
    $arParams['OK_TEXT'] = 'Спасибо, ваше сообщение принято.';
}

$arResult['ERROR_MESSAGE'] = [];
$arResult['FIELD_ERRORS'] = [];
$arResult['MESSAGE'] = '';
$arResult['AUTHOR_NAME'] = '';
$arResult['AUTHOR_EMAIL'] = '';
$arResult['AUTHOR_PHONE'] = '';
$isAjaxRequest = (string)($_POST['feedback_ajax'] ?? '') === 'Y';
$isFormSubmit = $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['submit'])
    && (!isset($_POST['PARAMS_HASH']) || hash_equals($arResult['PARAMS_HASH'], (string)$_POST['PARAMS_HASH']));

$sendAjaxResponse = static function (array $payload, int $status = 200) use ($APPLICATION): void {
    $APPLICATION->RestartBuffer();
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    echo Json::encode($payload);
    die();
};

$addFieldError = static function (string $field, string $message) use (&$arResult): void {
    $arResult['ERROR_MESSAGE'][] = $message;
    $arResult['FIELD_ERRORS'][$field][] = $message;
};

$normalizeFiles = static function (array $files): array {
    $normalized = [];

    if (!isset($files['name']) || !is_array($files['name'])) {
        return isset($files['name']) && $files['name'] !== '' ? [$files] : [];
    }

    foreach ($files['name'] as $index => $name) {
        if ((string)$name === '') {
            continue;
        }

        $normalized[] = [
            'name' => $name,
            'type' => $files['type'][$index] ?? '',
            'tmp_name' => $files['tmp_name'][$index] ?? '',
            'error' => $files['error'][$index] ?? UPLOAD_ERR_NO_FILE,
            'size' => $files['size'][$index] ?? 0,
        ];
    }

    return $normalized;
};

$validateFiles = static function (array $files) use ($arParams, &$arResult): array {
    $validated = [];
    $files = array_slice($files, 0, $arParams['MAX_FILE_COUNT'] + 1);

    if (count($files) > $arParams['MAX_FILE_COUNT']) {
        $arResult['ERROR_MESSAGE'][] = 'Можно прикрепить не больше ' . $arParams['MAX_FILE_COUNT'] . ' файлов.';
        $arResult['FIELD_ERRORS']['files'][] = 'Можно прикрепить не больше ' . $arParams['MAX_FILE_COUNT'] . ' файлов.';

        return [];
    }

    foreach ($files as $file) {
        if ((int)$file['error'] === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        if ((int)$file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file((string)$file['tmp_name'])) {
            $message = 'Не удалось загрузить файл ' . (string)$file['name'] . '.';
            $arResult['ERROR_MESSAGE'][] = $message;
            $arResult['FIELD_ERRORS']['files'][] = $message;
            continue;
        }

        if ((int)$file['size'] > $arParams['MAX_FILE_SIZE']) {
            $message = 'Файл ' . (string)$file['name'] . ' больше 50 МБ.';
            $arResult['ERROR_MESSAGE'][] = $message;
            $arResult['FIELD_ERRORS']['files'][] = $message;
            continue;
        }

        $extension = mb_strtolower((string)pathinfo((string)$file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $arParams['ALLOWED_EXTENSIONS'], true)) {
            $message = 'Файл ' . (string)$file['name'] . ' имеет неподдерживаемый формат.';
            $arResult['ERROR_MESSAGE'][] = $message;
            $arResult['FIELD_ERRORS']['files'][] = $message;
            continue;
        }

        $validated[] = $file;
    }

    return $validated;
};

$saveFiles = static function (array $files) use (&$arResult): array {
    $savedFiles = [];

    foreach ($files as $file) {
        $fileId = CFile::SaveFile($file, 'feedback');
        if ((int)$fileId > 0) {
            $savedFiles[] = [
                'ID' => (int)$fileId,
                'NAME' => (string)$file['name'],
                'SIZE' => (int)$file['size'],
            ];
        } else {
            $arResult['ERROR_MESSAGE'][] = 'Не удалось сохранить файл ' . (string)$file['name'] . '.';
        }
    }

    return $savedFiles;
};

$isRequired = static function (string $field) use ($arParams): bool {
    return in_array(strtoupper($field), $arParams['REQUIRED_FIELDS'], true);
};

$saveWebFormResult = static function (array $values, array $savedFiles) use ($arParams, &$arResult): void {
    if ($arParams['WEB_FORM_SID'] === '' || !Loader::includeModule('form')) {
        return;
    }

    $form = CForm::GetBySID($arParams['WEB_FORM_SID'])->Fetch();

    if (!$form) {
        $arResult['ERROR_MESSAGE'][] = 'Веб-форма для обработки заявки не найдена.';
        return;
    }

    $answers = [];
    $fields = CFormField::GetList((int)$form['ID'], '', 's_sort', 'asc', ['ACTIVE' => 'Y']);

    while ($field = $fields->Fetch()) {
        $answer = CFormAnswer::GetList((int)$field['ID'])->Fetch();

        if ($answer) {
            $answers[$field['SID']] = [
                'FIELD_ID' => (int)$field['ID'],
                'ANSWER_ID' => (int)$answer['ID'],
                'FIELD_TYPE' => (string)$answer['FIELD_TYPE'],
                'MESSAGE' => (string)$answer['MESSAGE'],
                'VALUE' => (string)$answer['VALUE'],
            ];
        }
    }

    $resultValues = [];
    $defaultStatusId = (int)CFormStatus::GetDefault((int)$form['ID']);

    if ($defaultStatusId <= 0) {
        $arResult['ERROR_MESSAGE'][] = 'Для веб-формы не настроен статус по умолчанию.';

        return;
    }

    $resultValues['status_' . $form['SID']] = $defaultStatusId;
    $textMap = [
        'REQUEST_NAME' => $values['name'],
        'REQUEST_EMAIL' => $values['email'],
        'REQUEST_PHONE' => $values['phone'],
        'REQUEST_MESSAGE' => $values['message'],
        'REQUEST_SOURCE' => $values['source'],
        'REQUEST_PAGE' => $values['page'],
    ];

    foreach ($textMap as $sid => $value) {
        if (!isset($answers[$sid])) {
            continue;
        }

        $resultValues['form_' . $answers[$sid]['FIELD_TYPE'] . '_' . $answers[$sid]['ANSWER_ID']] = $value;
    }

    $resultId = (int)CFormResult::Add((int)$form['ID'], $resultValues, 'N');

    if ($resultId <= 0) {
        $arResult['ERROR_MESSAGE'][] = 'Не удалось сохранить заявку в веб-форму: ' . trim(strip_tags((string)$GLOBALS['strError']));
        return;
    }

    foreach (array_slice($savedFiles, 0, 5) as $index => $file) {
        $sid = 'REQUEST_FILE_' . ($index + 1);

        if (!isset($answers[$sid])) {
            continue;
        }

        CFormResult::AddAnswer([
            'RESULT_ID' => $resultId,
            'FORM_ID' => (int)$form['ID'],
            'FIELD_ID' => $answers[$sid]['FIELD_ID'],
            'ANSWER_ID' => $answers[$sid]['ANSWER_ID'],
            'ANSWER_TEXT' => $answers[$sid]['MESSAGE'],
            'ANSWER_VALUE' => $answers[$sid]['VALUE'],
            'USER_TEXT' => $file['NAME'],
            'USER_FILE_ID' => $file['ID'],
            'USER_FILE_NAME' => $file['NAME'],
            'USER_FILE_IS_IMAGE' => 'N',
            'USER_FILE_HASH' => md5(uniqid((string)$file['ID'], true)),
            'USER_FILE_SIZE' => $file['SIZE'],
        ]);
    }
};

if ($isFormSubmit) {
    if (check_bitrix_sessid()) {
        $name = trim((string)($_POST['user_name'] ?? ''));
        $email = trim((string)($_POST['user_email'] ?? ''));
        $phone = trim((string)($_POST['user_phone'] ?? ''));
        $message = trim((string)($_POST['MESSAGE'] ?? ''));

        if ($isRequired('NAME') && mb_strlen($name) <= 1) {
            $addFieldError('name', 'Укажите имя.');
        }

        if ($isRequired('EMAIL') && mb_strlen($email) <= 1) {
            $addFieldError('email', 'Укажите e-mail.');
        } elseif ($email !== '' && !check_email($email)) {
            $addFieldError('email', 'Указан некорректный e-mail.');
        }

        if ($isRequired('PHONE') && mb_strlen($phone) <= 5) {
            $addFieldError('phone', 'Укажите телефон.');
        }

        if ($isRequired('MESSAGE') && mb_strlen($message) <= 3) {
            $addFieldError('message', 'Напишите сообщение.');
        }

        if (
            $arParams['CONSENT_AGREEMENT_ID'] > 0
            && (string)($_POST[$arParams['CONSENT_INPUT_NAME']] ?? '') !== 'Y'
        ) {
            $addFieldError('consent', 'Подтвердите согласие на обработку персональных данных.');
        }

        if ($arParams['USE_CAPTCHA'] === 'Y') {
            $captcha = new CCaptcha();
            $captchaCode = (string)($_POST['captcha_sid'] ?? '');
            $captchaWord = (string)($_POST['captcha_word'] ?? '');

            if ($captchaCode === '' || $captchaWord === '') {
                $addFieldError('captcha', 'Введите код с картинки.');
            } elseif (!$captcha->CheckCodeCrypt($captchaWord, $captchaCode)) {
                $addFieldError('captcha', 'Код с картинки введен неверно.');
            }
        }

        $validatedFiles = $validateFiles($normalizeFiles($_FILES['feedback_files'] ?? []));

        if (empty($arResult['ERROR_MESSAGE'])) {
            $savedFiles = $saveFiles($validatedFiles);
            $fileIds = array_column($savedFiles, 'ID');
        }

        if (empty($arResult['ERROR_MESSAGE'])) {
            $fields = [
                'AUTHOR' => $name,
                'AUTHOR_EMAIL' => $email,
                'AUTHOR_PHONE' => $phone,
                'EMAIL_TO' => $arParams['EMAIL_TO'],
                'TEXT' => $message,
            ];

            $saveWebFormResult([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'message' => $message,
                'source' => $arParams['FORM_SOURCE'],
                'page' => (string)($_SERVER['HTTP_REFERER'] ?? $APPLICATION->GetCurPageParam('', ['success'])),
            ], $savedFiles);
        }

        if (empty($arResult['ERROR_MESSAGE'])) {
            if (!empty($arParams['EVENT_MESSAGE_ID']) && is_array($arParams['EVENT_MESSAGE_ID'])) {
                foreach ($arParams['EVENT_MESSAGE_ID'] as $messageId) {
                    if ((int)$messageId > 0) {
                        CEvent::SendImmediate($arParams['EVENT_NAME'], SITE_ID, $fields, 'N', (int)$messageId, $fileIds);
                    }
                }
            } else {
                CEvent::SendImmediate($arParams['EVENT_NAME'], SITE_ID, $fields, 'N', '', $fileIds);
            }

            if ($arParams['CONSENT_AGREEMENT_ID'] > 0) {
                Consent::addByContext(
                    $arParams['CONSENT_AGREEMENT_ID'],
                    'main.feedback',
                    'contact_form',
                    [
                        'ITEMS' => [
                            ['CODE' => 'NAME', 'VALUE' => $name],
                            ['CODE' => 'EMAIL', 'VALUE' => $email],
                            ['CODE' => 'PHONE', 'VALUE' => $phone],
                            ['CODE' => 'MESSAGE', 'VALUE' => $message],
                        ],
                    ]
                );
            }

            $_SESSION['MF_NAME'] = htmlspecialcharsbx($name);
            $_SESSION['MF_EMAIL'] = htmlspecialcharsbx($email);
            $_SESSION['MF_PHONE'] = htmlspecialcharsbx($phone);

            $event = new Event('main', 'onFeedbackFormSubmit', $fields);
            $event->send();

            if ($isAjaxRequest) {
                $sendAjaxResponse([
                    'success' => true,
                    'message' => $arParams['OK_TEXT'],
                ]);
            }

            LocalRedirect($APPLICATION->GetCurPageParam('success=' . $arResult['PARAMS_HASH'], ['success']));
        }

        $arResult['MESSAGE'] = htmlspecialcharsbx($message);
        $arResult['AUTHOR_NAME'] = htmlspecialcharsbx($name);
        $arResult['AUTHOR_EMAIL'] = htmlspecialcharsbx($email);
        $arResult['AUTHOR_PHONE'] = htmlspecialcharsbx($phone);
    } else {
        $arResult['ERROR_MESSAGE'][] = 'Сессия истекла. Отправьте форму повторно.';
    }
} elseif (isset($_REQUEST['success']) && hash_equals($arResult['PARAMS_HASH'], (string)$_REQUEST['success'])) {
    $arResult['OK_MESSAGE'] = $arParams['OK_TEXT'];
}

if (empty($arResult['ERROR_MESSAGE'])) {
    if ($USER->IsAuthorized()) {
        $arResult['AUTHOR_NAME'] = $USER->GetFormattedName(false);
        $arResult['AUTHOR_EMAIL'] = htmlspecialcharsbx($USER->GetEmail());
    } else {
        if (!empty($_SESSION['MF_NAME'])) {
            $arResult['AUTHOR_NAME'] = htmlspecialcharsbx((string)$_SESSION['MF_NAME']);
        }

        if (!empty($_SESSION['MF_EMAIL'])) {
            $arResult['AUTHOR_EMAIL'] = htmlspecialcharsbx((string)$_SESSION['MF_EMAIL']);
        }

        if (!empty($_SESSION['MF_PHONE'])) {
            $arResult['AUTHOR_PHONE'] = htmlspecialcharsbx((string)$_SESSION['MF_PHONE']);
        }
    }
}

if ($arParams['USE_CAPTCHA'] === 'Y') {
    $arResult['capCode'] = htmlspecialcharsbx($APPLICATION->CaptchaGetCode());
}

if ($isAjaxRequest && $isFormSubmit) {
    $sendAjaxResponse([
        'success' => false,
        'message' => (string)($arResult['ERROR_MESSAGE'][0] ?? 'Не удалось отправить форму.'),
        'fieldErrors' => $arResult['FIELD_ERRORS'],
    ], 422);
}

$this->IncludeComponentTemplate();
