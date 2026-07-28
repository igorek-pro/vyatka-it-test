<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$templatePath = SITE_TEMPLATE_PATH;
?>
<div class="site-modal" id="request-modal" data-modal aria-hidden="true">
    <div class="site-modal__backdrop" data-modal-close></div>
    <section
        class="site-modal__dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="request-modal-title"
        aria-describedby="request-modal-description"
        tabindex="-1"
    >
        <button class="site-modal__close" type="button" aria-label="Закрыть окно" data-modal-close>
            <img src="<?= $templatePath ?>/assets/icons/close-modal.svg" width="16" height="16" alt="">
        </button>
        <header class="site-modal__header">
            <h2 class="site-modal__title" id="request-modal-title">
                <?php
                $APPLICATION->IncludeComponent(
                    'bitrix:main.include',
                    '',
                    [
                        'AREA_FILE_SHOW' => 'file',
                        'PATH' => SITE_DIR . 'include/modal/request_title.php',
                        'EDIT_TEMPLATE' => '',
                    ],
                    false,
                    ['HIDE_ICONS' => 'N']
                );
                ?>
            </h2>
            <p class="site-modal__description" id="request-modal-description">
                <?php
                $APPLICATION->IncludeComponent(
                    'bitrix:main.include',
                    '',
                    [
                        'AREA_FILE_SHOW' => 'file',
                        'PATH' => SITE_DIR . 'include/modal/request_description.php',
                        'EDIT_TEMPLATE' => '',
                    ],
                    false,
                    ['HIDE_ICONS' => 'N']
                );
                ?>
            </p>
        </header>
        <div class="site-modal__body">
            <?php
            $APPLICATION->IncludeComponent(
                'bitrix:main.include',
                '',
                [
                    'AREA_FILE_SHOW' => 'file',
                    'PATH' => SITE_DIR . 'include/modal/request.php',
                    'EDIT_TEMPLATE' => '',
                ],
                false,
                ['HIDE_ICONS' => 'N']
            );
            ?>
        </div>
    </section>
</div>
