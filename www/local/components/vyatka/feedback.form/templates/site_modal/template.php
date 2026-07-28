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

$hasNameError = $hasFieldError('name');
$hasPhoneError = $hasFieldError('phone');
$hasMessageError = $hasFieldError('message');
$hasConsentError = $hasFieldError('consent');
$formClasses = ['site-modal-form'];

if (!empty($fieldErrors)) {
    $formClasses[] = 'has-validation-errors';
}
?>
<div class="site-modal-feedback">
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

    <form class="<?= implode(' ', $formClasses) ?>" action="<?= POST_FORM_ACTION_URI ?>" method="post" data-feedback-ajax novalidate>
        <?= bitrix_sessid_post() ?>
        <div class="site-modal-form__fields">
            <div class="modal-field">
                <input
                    class="modal-field__control"
                    type="text"
                    id="requestModalName"
                    name="user_name"
                    value="<?= htmlspecialcharsbx($arResult['AUTHOR_NAME']) ?>"
                    placeholder="Ваше имя"
                    autocomplete="name"
                    aria-invalid="<?= $hasNameError ? 'true' : 'false' ?>"
                    <?= $describe($hasNameError, 'requestModalNameError') ?>
                >
                <label class="modal-field__label" for="requestModalName">Ваше имя</label>
                <p class="form-field__error" id="requestModalNameError" data-field-error="user_name" aria-live="polite"><?= $getFieldError('name') ?></p>
            </div>
            <div class="modal-field">
                <input
                    class="modal-field__control"
                    type="tel"
                    id="requestModalPhone"
                    name="user_phone"
                    value="<?= htmlspecialcharsbx($arResult['AUTHOR_PHONE']) ?>"
                    placeholder="Телефон"
                    autocomplete="tel"
                    data-required-message="Укажите телефон."
                    aria-invalid="<?= $hasPhoneError ? 'true' : 'false' ?>"
                    <?= $describe($hasPhoneError, 'requestModalPhoneError') ?>
                    required
                >
                <label class="modal-field__label" for="requestModalPhone">Телефон<span aria-hidden="true">*</span></label>
                <p class="form-field__error" id="requestModalPhoneError" data-field-error="user_phone" aria-live="polite"><?= $getFieldError('phone') ?></p>
            </div>
            <div class="modal-field modal-field--textarea">
                <textarea
                    class="modal-field__control"
                    id="requestModalMessage"
                    name="MESSAGE"
                    placeholder="Сообщение"
                    rows="4"
                    minlength="4"
                    data-required-message="Напишите сообщение."
                    data-minlength-message="Напишите сообщение."
                    aria-invalid="<?= $hasMessageError ? 'true' : 'false' ?>"
                    <?= $describe($hasMessageError, 'requestModalMessageError') ?>
                    required
                ><?= htmlspecialcharsbx((string)($arResult['MESSAGE'] ?? '')) ?></textarea>
                <label class="modal-field__label" for="requestModalMessage">Сообщение<span aria-hidden="true">*</span></label>
                <p class="form-field__error" id="requestModalMessageError" data-field-error="MESSAGE" aria-live="polite"><?= $getFieldError('message') ?></p>
            </div>
        </div>

        <?php if ($arParams['CONSENT_AGREEMENT_ID'] > 0): ?>
            <?php
            $APPLICATION->IncludeComponent(
                'bitrix:main.userconsent.request',
                'site_contact',
                [
                    'ID' => $arParams['CONSENT_AGREEMENT_ID'],
                    'AUTO_SAVE' => 'Y',
                    'IS_CHECKED' => 'Y',
                    'IS_LOADED' => 'N',
                    'REQUIRED' => 'Y',
                    'ORIGINATOR_ID' => 'main.feedback',
                    'ORIGIN_ID' => 'request_modal',
                    'INPUT_NAME' => $arParams['CONSENT_INPUT_NAME'],
                    'VALIDATION_ERROR' => $getFieldError('consent'),
                ],
                false,
                ['HIDE_ICONS' => 'Y']
            );
            ?>
            <p class="form-field__error form-field__error--consent" id="requestModalConsentError" data-field-error="<?= htmlspecialcharsbx($arParams['CONSENT_INPUT_NAME']) ?>" aria-live="polite"><?= $getFieldError('consent') ?></p>
        <?php endif; ?>

        <input type="hidden" name="PARAMS_HASH" value="<?= htmlspecialcharsbx($arResult['PARAMS_HASH']) ?>">
        <button class="button button--primary site-modal-form__submit" type="submit" name="submit">Отправить</button>
    </form>
</div>
