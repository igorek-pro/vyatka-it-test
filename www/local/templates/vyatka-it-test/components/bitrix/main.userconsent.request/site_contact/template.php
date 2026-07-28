<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arParams */
/** @var array $arResult */

$config = \Bitrix\Main\Web\Json::encode($arResult['CONFIG']);
$validationError = trim((string)($arParams['VALIDATION_ERROR'] ?? ''));

$linkClassName = 'main-user-consent-request-announce form-consent__text';
if ($arResult['URL']) {
    $url = htmlspecialcharsbx((string)$arResult['URL']);
    $labelParts = explode('%', htmlspecialcharsbx($arResult['LABEL']));
    $label = implode('', array_merge(
        array_slice($labelParts, 0, 1),
        ['<a href="' . $url . '" target="_blank" rel="noopener">'],
        array_slice($labelParts, 1, 1),
        ['</a>'],
        array_slice($labelParts, 2)
    ));
} else {
    $label = htmlspecialcharsbx($arResult['INPUT_LABEL']);
    $linkClassName .= ' main-user-consent-request-announce-link';
}
?>
<label data-bx-user-consent="<?= htmlspecialcharsbx($config) ?>" class="main-user-consent-request form-consent">
    <input
        class="form-consent__input"
        type="checkbox"
        value="Y"
        name="<?= htmlspecialcharsbx($arParams['INPUT_NAME']) ?>"
        aria-invalid="<?= $validationError !== '' ? 'true' : 'false' ?>"
        <?= $validationError !== '' ? 'aria-describedby="contactFeedbackConsentError"' : '' ?>
        <?= $arParams['IS_CHECKED'] ? 'checked' : '' ?>
        <?= $arParams['REQUIRED'] ? 'required' : '' ?>
    >
    <span class="form-consent__box" aria-hidden="true"></span>
    <span class="<?= $linkClassName ?>"><?= $label ?><?php if ($arParams['REQUIRED']): ?><span class="form-consent__required" aria-hidden="true">*</span><?php endif; ?></span>
</label>
<div data-bx-template="main-user-consent-request-loader" style="display: none;">
    <div class="main-user-consent-request-popup">
        <div class="main-user-consent-request-popup-cont">
            <div data-bx-head="" class="main-user-consent-request-popup-header"></div>
            <div class="main-user-consent-request-popup-body">
                <div data-bx-loader="" class="main-user-consent-request-loader">
                    <svg class="main-user-consent-request-circular" viewBox="25 25 50 50">
                        <circle class="main-user-consent-request-path" cx="50" cy="50" r="20" fill="none" stroke-width="1" stroke-miterlimit="10"></circle>
                    </svg>
                </div>
                <div data-bx-content="" class="main-user-consent-request-popup-content">
                    <div class="main-user-consent-request-popup-textarea-block">
                        <div data-bx-textarea="" class="main-user-consent-request-popup-text"></div>
                        <div data-bx-link="" style="display: none;" class="main-user-consent-request-popup-link">
                            <div>Откройте текст согласия в отдельном окне.</div>
                            <div><a target="_blank" rel="noopener"></a></div>
                        </div>
                    </div>
                    <div class="main-user-consent-request-popup-buttons">
                        <span data-bx-btn-accept="" class="main-user-consent-request-popup-button main-user-consent-request-popup-button-acc">Y</span>
                        <span data-bx-btn-reject="" class="main-user-consent-request-popup-button main-user-consent-request-popup-button-rej">N</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
