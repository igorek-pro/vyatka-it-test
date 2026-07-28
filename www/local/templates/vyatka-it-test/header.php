<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Page\Asset;

$asset = Asset::getInstance();
$templatePath = SITE_TEMPLATE_PATH;
$asset->addCss($templatePath . '/css/template.css');
$asset->addCss($templatePath . '/template_styles.css');
$asset->addJs($templatePath . '/js/template.js');
?>
<!doctype html>
<html lang="<?= LANGUAGE_ID ?>">
<head>
    <meta charset="<?= defined('SITE_CHARSET') ? SITE_CHARSET : 'UTF-8' ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php $APPLICATION->ShowTitle(); ?></title>
    <link rel="icon" href="<?= SITE_DIR ?>favicon.ico">
    <?php $APPLICATION->ShowHead(); ?>
</head>
<body class="site-page">
<div id="panel"><?php $APPLICATION->ShowPanel(); ?></div>
<a class="skip-link" href="#main-content">Перейти к содержанию</a>
<header class="site-header">
    <div class="site-container site-header__inner">
        <a class="site-logo" href="<?= SITE_DIR ?>" aria-label="На главную">
            <img src="<?= $templatePath ?>/assets/icons/logo.svg" width="104" height="39" alt="">
        </a>

        <nav class="site-nav" aria-label="Основная навигация" id="site-nav">
            <?php
            $APPLICATION->IncludeComponent(
                'bitrix:menu',
                'site_header',
                [
                    'ROOT_MENU_TYPE' => 'top',
                    'MAX_LEVEL' => '1',
                    'MENU_CACHE_TYPE' => 'A',
                    'MENU_CACHE_TIME' => '36000000',
                    'MENU_CACHE_USE_GROUPS' => 'Y',
                    'MENU_CACHE_GET_VARS' => [],
                    'CACHE_SELECTED_ITEMS' => 'N',
                    'USE_EXT' => 'N',
                    'DELAY' => 'N',
                    'ALLOW_MULTI_SELECT' => 'N',
                ],
                false
            );
            ?>
        </nav>

        <div class="site-header__actions">
            <a class="icon-button site-header__cart" href="<?= SITE_DIR ?>personal/cart/" aria-label="Корзина">
                <img src="<?= $templatePath ?>/assets/icons/cart.svg" width="22" height="20" alt="">
                <span class="site-header__basket-count is-empty" data-basket-count data-basket-count-endpoint="<?= SITE_DIR ?>local/ajax/basket_count.php" aria-live="polite" aria-hidden="true"></span>
            </a>
            <button class="icon-button site-header__menu" type="button" aria-label="Открыть меню" aria-expanded="false" aria-controls="site-nav" data-menu-toggle>
                <span class="menu-icon" aria-hidden="true"></span>
            </button>
        </div>
    </div>
</header>
<main class="site-main" id="main-content">
