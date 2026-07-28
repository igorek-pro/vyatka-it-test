<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    die();
}

$count = (int)($arResult['NUM_PRODUCTS'] ?? 0);
?>
<span class="site-header__basket-count<?= $count > 0 ? '' : ' is-empty' ?>" data-basket-count aria-live="polite"<?= $count > 0 ? '' : ' aria-hidden="true"' ?>><?= $count > 0 ? $count : '' ?></span>
