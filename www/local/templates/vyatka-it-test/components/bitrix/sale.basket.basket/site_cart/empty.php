<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

?>
<div class="site-basket-empty">
    <p class="site-basket-empty__title"><?= Loc::getMessage('SITE_BASKET_EMPTY_TITLE') ?></p>
    <p class="site-basket-empty__text"><?= Loc::getMessage('SITE_BASKET_EMPTY_TEXT') ?></p>
    <a class="site-basket-empty__link" href="<?= htmlspecialcharsbx($arParams['EMPTY_BASKET_HINT_PATH']) ?>">
        <?= Loc::getMessage('SITE_BASKET_TO_CATALOG') ?>
    </a>
</div>
