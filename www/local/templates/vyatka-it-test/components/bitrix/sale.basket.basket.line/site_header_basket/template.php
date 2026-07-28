<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    die();
}

$cartId = 'site_basket_' . $this->randString();
$arParams['cartId'] = $cartId;
$this->addExternalJs($templateFolder . '/script.js');
?>
<span id="<?= $cartId ?>" class="site-header__basket-widget">
    <?php $frame = $this->createFrame($cartId, false)->begin(); ?>
    <?php require __DIR__ . '/ajax_template.php'; ?>
    <?php $frame->beginStub(); ?>
    <?php $arResult['COMPOSITE_STUB'] = 'Y'; ?>
    <?php require __DIR__ . '/top_template.php'; ?>
    <?php unset($arResult['COMPOSITE_STUB']); ?>
    <?php $frame->end(); ?>
</span>
<script>
    BX.ready(function () {
        var cart = new BitrixSmallCart();
        cart.siteId = '<?= CUtil::JSEscape(SITE_ID) ?>';
        cart.cartId = '<?= CUtil::JSEscape($cartId) ?>';
        cart.ajaxPath = '<?= CUtil::JSEscape($componentPath) ?>/ajax.php';
        cart.templateName = '<?= CUtil::JSEscape($templateName) ?>';
        cart.arParams = <?= CUtil::PhpToJSObject($arParams) ?>;
        cart.activate();
    });
</script>
