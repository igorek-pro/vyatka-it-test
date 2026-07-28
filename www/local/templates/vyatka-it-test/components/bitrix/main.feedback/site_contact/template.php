<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arParams */
/** @var array $arResult */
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

    <form class="contact-form" action="<?= POST_FORM_ACTION_URI ?>" method="post">
        <?= bitrix_sessid_post() ?>
        <div class="form-field form-field--floating">
            <label class="form-label" for="mainFeedbackName">
                <?= GetMessage('MFT_NAME') ?>
                <?php if (empty($arParams['REQUIRED_FIELDS']) || in_array('NAME', $arParams['REQUIRED_FIELDS'], true)): ?>
                    <span aria-hidden="true">*</span>
                <?php endif; ?>
            </label>
            <input
                class="form-control"
                type="text"
                id="mainFeedbackName"
                name="user_name"
                value="<?= htmlspecialcharsbx($arResult['AUTHOR_NAME']) ?>"
                placeholder="<?= GetMessage('MFT_NAME') ?>"
                autocomplete="name"
                <?php if (empty($arParams['REQUIRED_FIELDS']) || in_array('NAME', $arParams['REQUIRED_FIELDS'], true)): ?>required<?php endif; ?>
            >
        </div>

        <div class="form-field form-field--floating">
            <label class="form-label" for="mainFeedbackEmail">
                <?= GetMessage('MFT_EMAIL') ?>
                <?php if (empty($arParams['REQUIRED_FIELDS']) || in_array('EMAIL', $arParams['REQUIRED_FIELDS'], true)): ?>
                    <span aria-hidden="true">*</span>
                <?php endif; ?>
            </label>
            <input
                class="form-control"
                type="email"
                id="mainFeedbackEmail"
                name="user_email"
                value="<?= htmlspecialcharsbx($arResult['AUTHOR_EMAIL']) ?>"
                placeholder="<?= GetMessage('MFT_EMAIL') ?>"
                autocomplete="email"
                <?php if (empty($arParams['REQUIRED_FIELDS']) || in_array('EMAIL', $arParams['REQUIRED_FIELDS'], true)): ?>required<?php endif; ?>
            >
        </div>

        <div class="form-field form-field--floating">
            <label class="form-label" for="mainFeedbackMessage">
                <?= GetMessage('MFT_MESSAGE') ?>
                <?php if (empty($arParams['REQUIRED_FIELDS']) || in_array('MESSAGE', $arParams['REQUIRED_FIELDS'], true)): ?>
                    <span aria-hidden="true">*</span>
                <?php endif; ?>
            </label>
            <textarea class="form-control form-control--textarea" id="mainFeedbackMessage" name="MESSAGE" rows="6" placeholder="<?= GetMessage('MFT_MESSAGE') ?>"><?= htmlspecialcharsbx((string)($arResult['MESSAGE'] ?? '')) ?></textarea>
        </div>

        <?php if ($arParams['USE_CAPTCHA'] === 'Y'): ?>
            <fieldset class="form-field captcha-field">
                <legend class="form-label"><?= GetMessage('MFT_CAPTCHA') ?></legend>
                <input type="hidden" name="captcha_sid" value="<?= htmlspecialcharsbx($arResult['capCode']) ?>">
                <img class="captcha-field__image" src="/bitrix/tools/captcha.php?captcha_sid=<?= htmlspecialcharsbx($arResult['capCode']) ?>" width="180" height="40" alt="CAPTCHA">
                <label class="form-label" for="mainFeedbackCaptcha">
                    <?= GetMessage('MFT_CAPTCHA_CODE') ?><span aria-hidden="true">*</span>
                </label>
                <input class="form-control captcha-field__input" type="text" id="mainFeedbackCaptcha" name="captcha_word" maxlength="50" required>
            </fieldset>
        <?php endif; ?>

        <input type="hidden" name="PARAMS_HASH" value="<?= htmlspecialcharsbx($arResult['PARAMS_HASH']) ?>">
        <button class="button button--primary" type="submit" name="submit"><?= GetMessage('MFT_SUBMIT') ?></button>
    </form>
</div>
