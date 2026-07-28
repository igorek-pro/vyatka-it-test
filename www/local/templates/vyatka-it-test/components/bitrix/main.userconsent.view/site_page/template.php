<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arResult */
?>
<article class="article-body agreement-content">
    <?php if ($arResult['IS_HTML']): ?>
        <?= $arResult['HTML'] ?>
    <?php else: ?>
        <?= nl2br(htmlspecialcharsbx((string)$arResult['TEXT'])) ?>
    <?php endif; ?>
</article>
