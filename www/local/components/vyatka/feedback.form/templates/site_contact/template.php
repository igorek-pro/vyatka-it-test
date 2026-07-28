<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arParams */
/** @var array $arResult */

$fieldErrors = is_array($arResult['FIELD_ERRORS'] ?? null) ? $arResult['FIELD_ERRORS'] : [];
$getFieldError = static function (string $field) use ($fieldErrors): string {
    return htmlspecialcharsbx((string)($fieldErrors[$field][0] ?? ''));
};
$hasFieldError = static function (string $field) use ($fieldErrors): bool {
    return !empty($fieldErrors[$field]);
};
$describe = static function (bool $hasError, string $errorId): string {
    return $hasError ? ' aria-describedby="' . $errorId . '"' : '';
};
$isRequired = static function (string $field) use ($arParams): bool {
    return in_array(strtoupper($field), array_map('strtoupper', (array)($arParams['REQUIRED_FIELDS'] ?? [])), true);
};

$hasNameError = $hasFieldError('name');
$hasEmailError = $hasFieldError('email');
$hasMessageError = $hasFieldError('message');
$hasFilesError = $hasFieldError('files');
$hasConsentError = $hasFieldError('consent');
$hasCaptchaError = $hasFieldError('captcha');
$formClasses = ['contact-form'];

if (!empty($fieldErrors)) {
    $formClasses[] = 'has-validation-errors';
}

if ($hasConsentError) {
    $formClasses[] = 'has-consent-error';
}
?>
<div class="contact-feedback">
    <?php if (!empty($arResult['ERROR_MESSAGE'])): ?>
        <div class="form-message form-message--error" role="alert">
            <?php foreach ($arResult['ERROR_MESSAGE'] as $message): ?>
                <p><?= htmlspecialcharsbx($message) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($arResult['OK_MESSAGE'])): ?>
        <div class="form-message form-message--success" role="status">
            <?= htmlspecialcharsbx($arResult['OK_MESSAGE']) ?>
        </div>
    <?php endif; ?>

    <form class="<?= implode(' ', $formClasses) ?>" action="<?= POST_FORM_ACTION_URI ?>" method="post" enctype="multipart/form-data" data-feedback-ajax novalidate>
        <?= bitrix_sessid_post() ?>
        <div class="form-field form-field--floating">
            <label class="form-label" for="contactFeedbackName">
                Имя<?php if ($isRequired('NAME')): ?><span aria-hidden="true">*</span><?php endif; ?>
            </label>
            <input
                class="form-control"
                type="text"
                id="contactFeedbackName"
                name="user_name"
                value="<?= htmlspecialcharsbx($arResult['AUTHOR_NAME']) ?>"
                placeholder="Имя"
                autocomplete="name"
                minlength="2"
                data-required-message="Укажите имя."
                data-minlength-message="Укажите имя."
                aria-invalid="<?= $hasNameError ? 'true' : 'false' ?>"
                <?= $describe($hasNameError, 'contactFeedbackNameError') ?>
                <?php if ($isRequired('NAME')): ?>required<?php endif; ?>
            >
            <p class="form-field__error" id="contactFeedbackNameError" data-field-error="user_name" aria-live="polite"><?= $getFieldError('name') ?></p>
        </div>

        <div class="form-field form-field--floating">
            <label class="form-label" for="contactFeedbackEmail">
                E-mail<?php if ($isRequired('EMAIL')): ?><span aria-hidden="true">*</span><?php endif; ?>
            </label>
            <input
                class="form-control"
                type="email"
                id="contactFeedbackEmail"
                name="user_email"
                value="<?= htmlspecialcharsbx($arResult['AUTHOR_EMAIL']) ?>"
                placeholder="E-mail"
                autocomplete="email"
                data-required-message="Укажите e-mail."
                aria-invalid="<?= $hasEmailError ? 'true' : 'false' ?>"
                <?= $describe($hasEmailError, 'contactFeedbackEmailError') ?>
                <?php if ($isRequired('EMAIL')): ?>required<?php endif; ?>
            >
            <p class="form-field__error" id="contactFeedbackEmailError" data-field-error="user_email" aria-live="polite"><?= $getFieldError('email') ?></p>
        </div>

        <div class="form-field form-field--floating">
            <label class="form-label" for="contactFeedbackMessage">
                Сообщение<?php if ($isRequired('MESSAGE')): ?><span aria-hidden="true">*</span><?php endif; ?>
            </label>
            <textarea
                class="form-control form-control--textarea"
                id="contactFeedbackMessage"
                name="MESSAGE"
                rows="6"
                placeholder="Сообщение"
                minlength="4"
                data-required-message="Напишите сообщение."
                data-minlength-message="Напишите сообщение."
                aria-invalid="<?= $hasMessageError ? 'true' : 'false' ?>"
                <?= $describe($hasMessageError, 'contactFeedbackMessageError') ?>
                <?php if ($isRequired('MESSAGE')): ?>required<?php endif; ?>
            ><?= htmlspecialcharsbx((string)($arResult['MESSAGE'] ?? '')) ?></textarea>
            <p class="form-field__error" id="contactFeedbackMessageError" data-field-error="MESSAGE" aria-live="polite"><?= $getFieldError('message') ?></p>
        </div>

        <div class="form-field form-file" data-file-field>
            <label class="form-file__label" for="contactFeedbackFiles">
                <span class="form-file__icon" aria-hidden="true"></span>
                <span class="form-file__title">Прикрепить документ</span>
                <span class="form-file__hint">Формат файла docx, txt, pdf или xlsx<br>Объем не больше 50Мб</span>
            </label>
            <input
                class="visually-hidden"
                type="file"
                id="contactFeedbackFiles"
                name="feedback_files[]"
                accept=".docx,.txt,.pdf,.xlsx,application/pdf,text/plain,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                multiple
                aria-invalid="<?= $hasFilesError ? 'true' : 'false' ?>"
                <?= $describe($hasFilesError, 'contactFeedbackFilesError') ?>
                data-file-extensions="<?= htmlspecialcharsbx(implode(',', $arParams['ALLOWED_EXTENSIONS'])) ?>"
                data-file-input
                data-file-max-count="<?= (int)$arParams['MAX_FILE_COUNT'] ?>"
                data-file-max-size="<?= (int)$arParams['MAX_FILE_SIZE'] ?>"
            >
            <ul class="form-file__list" data-file-list aria-live="polite"></ul>
            <p class="form-field__error" id="contactFeedbackFilesError" data-field-error="feedback_files[]" aria-live="polite"><?= $getFieldError('files') ?></p>
        </div>

        <?php if ($arParams['CONSENT_AGREEMENT_ID'] > 0): ?>
            <?php
            $APPLICATION->IncludeComponent(
                'bitrix:main.userconsent.request',
                'site_contact',
                [
                    'ID' => $arParams['CONSENT_AGREEMENT_ID'],
                    'AUTO_SAVE' => 'Y',
                    'IS_CHECKED' => 'N',
                    'IS_LOADED' => 'N',
                    'REQUIRED' => 'Y',
                    'ORIGINATOR_ID' => 'main.feedback',
                    'ORIGIN_ID' => 'contact_form',
                    'INPUT_NAME' => $arParams['CONSENT_INPUT_NAME'],
                    'VALIDATION_ERROR' => $getFieldError('consent'),
                ],
                false,
                ['HIDE_ICONS' => 'Y']
            );
            ?>
            <p class="form-field__error form-field__error--consent" id="contactFeedbackConsentError" data-field-error="<?= htmlspecialcharsbx($arParams['CONSENT_INPUT_NAME']) ?>" aria-live="polite"><?= $getFieldError('consent') ?></p>
        <?php endif; ?>

        <?php if ($arParams['USE_CAPTCHA'] === 'Y'): ?>
            <fieldset class="form-field captcha-field">
                <legend class="form-label visually-hidden">Защита от автоматической отправки</legend>
                <input type="hidden" name="captcha_sid" value="<?= htmlspecialcharsbx($arResult['capCode']) ?>">
                <img class="captcha-field__image" src="/bitrix/tools/captcha.php?captcha_sid=<?= htmlspecialcharsbx($arResult['capCode']) ?>" width="180" height="40" alt="Код CAPTCHA">
                <label class="form-label" for="contactFeedbackCaptcha">
                    Код с картинки<span aria-hidden="true">*</span>
                </label>
                <input
                    class="form-control captcha-field__input"
                    type="text"
                    id="contactFeedbackCaptcha"
                    name="captcha_word"
                    maxlength="50"
                    data-required-message="Введите код с картинки."
                    aria-invalid="<?= $hasCaptchaError ? 'true' : 'false' ?>"
                    <?= $describe($hasCaptchaError, 'contactFeedbackCaptchaError') ?>
                    required
                >
                <p class="form-field__error" id="contactFeedbackCaptchaError" data-field-error="captcha_word" aria-live="polite"><?= $getFieldError('captcha') ?></p>
            </fieldset>
        <?php endif; ?>

        <input type="hidden" name="PARAMS_HASH" value="<?= htmlspecialcharsbx($arResult['PARAMS_HASH']) ?>">
        <button class="button button--primary" type="submit" name="submit">Отправить</button>
    </form>
</div>
