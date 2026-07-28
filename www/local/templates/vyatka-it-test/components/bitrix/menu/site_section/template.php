<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

if (empty($arResult)) {
    return;
}
?>
<ul class="section-menu">
    <?php foreach ($arResult as $item): ?>
        <?php
        $link = htmlspecialcharsbx($item['LINK']);
        $text = htmlspecialcharsbx($item['TEXT']);
        $isSelected = $item['SELECTED'] ? ' aria-current="page"' : '';
        ?>
        <li class="section-menu__item">
            <a class="section-menu__link<?= $item['SELECTED'] ? ' is-active' : '' ?>" href="<?= $link ?>"<?= $isSelected ?>><?= $text ?></a>
        </li>
    <?php endforeach; ?>
</ul>
