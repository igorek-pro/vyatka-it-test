<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Security\Sign\Signer;
use Bitrix\Main\UI\Extension;

/**
 * @var array $arParams
 * @var array $arResult
 * @var string $templateFolder
 * @var string $templateName
 * @var CBitrixBasketComponent $component
 * @var CBitrixComponentTemplate $this
 */

$coreTemplateFolder = '/bitrix/components/bitrix/sale.basket.basket/templates/bootstrap_v4';
$coreTemplatePath = $_SERVER['DOCUMENT_ROOT'] . $coreTemplateFolder;

\CJSCore::Init(['fx', 'popup', 'ajax']);
Extension::load(['ui.mustache']);

$this->addExternalJs($coreTemplateFolder . '/js/action-pool.js');
$this->addExternalJs($coreTemplateFolder . '/js/filter.js');
$this->addExternalJs($coreTemplateFolder . '/js/component.js');
$this->addExternalJs($templateFolder . '/init.js');

if (!empty($arResult['CURRENCIES'])) {
    \CJSCore::Init('currency');
}

?>
<section class="site-basket">
    <div class="site-container">
        <h1 class="site-basket__title"><?= Loc::getMessage('SITE_BASKET_TITLE') ?></h1>

        <?php if (empty($arResult['ERROR_MESSAGE'])): ?>
            <div class="site-basket__root" id="basket-root">
                <div class="site-basket__warning" id="basket-warning">
                    <button
                        class="site-basket__warning-close"
                        type="button"
                        data-entity="basket-items-warning-notification-close"
                        aria-label="<?= Loc::getMessage('SBB_DELETE') ?>"
                    >×</button>
                    <div data-entity="basket-general-warnings"></div>
                    <div data-entity="basket-item-warnings">
                        <?= Loc::getMessage('SBB_BASKET_ITEM_WARNING') ?>
                    </div>
                </div>

                <div class="site-basket__layout">
                    <div class="site-basket__items" id="basket-items-list-wrapper">
                        <div class="site-basket__items-container" id="basket-items-list-container">
                            <div
                                class="site-basket__overlay"
                                id="basket-items-list-overlay"
                                aria-hidden="true"
                            ></div>
                            <div id="basket-item-list">
                                <div
                                    class="site-basket__empty-filter"
                                    id="basket-item-list-empty-result"
                                >
                                    <?= Loc::getMessage('SBB_FILTER_EMPTY_RESULT') ?>
                                </div>
                                <table class="site-basket__table" id="basket-item-table">
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <?php if ($arParams['BASKET_WITH_ORDER_INTEGRATION'] !== 'Y'): ?>
                        <aside
                            class="site-basket__summary"
                            data-entity="basket-total-block"
                            aria-label="<?= Loc::getMessage('SITE_BASKET_TOTAL') ?>"
                        ></aside>
                    <?php endif; ?>
                </div>
            </div>
        <?php elseif (!empty($arResult['EMPTY_BASKET'])): ?>
            <?php include __DIR__ . '/empty.php'; ?>
        <?php else: ?>
            <?php ShowError($arResult['ERROR_MESSAGE']); ?>
        <?php endif; ?>
    </div>
</section>
<?php

if (empty($arResult['ERROR_MESSAGE'])) {
    include __DIR__ . '/js-templates/basket-item.php';
    include __DIR__ . '/js-templates/basket-total.php';

    $signer = new Signer();
    $signedTemplate = $signer->sign($templateName, 'sale.basket.basket');
    $signedParams = $signer->sign(
        base64_encode(serialize($arParams)),
        'sale.basket.basket'
    );

    $coreMessages = Loc::loadLanguageFile($coreTemplatePath . '/template.php');
    $config = [
        'messages' => $coreMessages,
        'currencies' => $arResult['CURRENCIES'] ?? [],
        'component' => [
            'result' => $arResult,
            'params' => $arParams,
            'template' => $signedTemplate,
            'signedParamsString' => $signedParams,
            'siteId' => $component->getSiteId(),
            'siteTemplateId' => $component->getSiteTemplateId(),
            'templateFolder' => $templateFolder,
        ],
    ];
    ?>
    <script id="site-basket-config" type="application/json"><?=
        json_encode(
            $config,
            JSON_HEX_TAG
            | JSON_HEX_AMP
            | JSON_HEX_APOS
            | JSON_HEX_QUOT
            | JSON_UNESCAPED_UNICODE
            | JSON_THROW_ON_ERROR
        )
    ?></script>
    <?php
}
