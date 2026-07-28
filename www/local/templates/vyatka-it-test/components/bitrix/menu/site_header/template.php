<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

if (empty($arResult)) {
    return;
}
?>
<ul class="menu-list">
    <?php foreach ($arResult as $item): ?>
        <?php
        $link = htmlspecialcharsbx($item['LINK']);
        $text = htmlspecialcharsbx($item['TEXT']);
        $isSelected = $item['SELECTED'] ? ' aria-current="page"' : '';
        ?>
        <li class="menu-list__item">
            <a class="menu-list__link<?= $item['SELECTED'] ? ' is-active' : '' ?>" href="<?= $link ?>"<?= $isSelected ?>><?= $text ?></a>
        </li>
    <?php endforeach; ?>
</ul>
