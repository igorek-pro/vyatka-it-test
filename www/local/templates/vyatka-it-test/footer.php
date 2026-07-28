<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$templatePath = SITE_TEMPLATE_PATH;
?>
</main>
<?php require __DIR__ . '/include/modals.php'; ?>
<footer class="site-footer">
    <div class="site-container">
        <a class="site-logo site-footer__logo" href="<?= SITE_DIR ?>" aria-label="На главную">
            <img src="<?= $templatePath ?>/assets/icons/logo.svg" width="104" height="39" alt="">
        </a>
        <div class="site-footer__bottom">
            <div class="site-footer__copyright">
                <?php
                $APPLICATION->IncludeComponent(
                    'bitrix:main.include',
                    '',
                    [
                        'AREA_FILE_SHOW' => 'file',
                        'PATH' => SITE_DIR . 'include/copyright.php',
                        'EDIT_TEMPLATE' => '',
                    ],
                    false,
                    ['HIDE_ICONS' => 'N']
                );
                ?>
            </div>
            <nav class="site-footer__links" aria-label="Документы">
                <?php
                $APPLICATION->IncludeComponent(
                    'bitrix:menu',
                    'site_header',
                    [
                        'ROOT_MENU_TYPE' => 'bottom',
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
            <a class="site-footer__credit" href="https://vyatka-it.ru/" rel="noopener">Разработано в Вятка IT</a>
        </div>
    </div>
</footer>
</body>
</html>
