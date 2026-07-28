<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arResult */

$this->setFrameMode(true);
?>
<?php if (!empty($arResult['ITEMS'])): ?>
    <div class="top-news-slider__viewport" data-slider-viewport>
        <div class="news-grid top-news-grid" data-slider-track>
            <?php foreach ($arResult['ITEMS'] as $item): ?>
                <?php
                $this->AddEditAction($item['ID'], $item['EDIT_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_EDIT'));
                $this->AddDeleteAction($item['ID'], $item['DELETE_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_DELETE'), ['CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')]);

                $title = htmlspecialcharsbx((string)$item['NAME']);
                $url = htmlspecialcharsbx((string)$item['DETAIL_PAGE_URL']);
                $text = trim(html_entity_decode(strip_tags((string)($item['PREVIEW_TEXT'] ?? '')), ENT_QUOTES | ENT_HTML5, LANG_CHARSET));
                $picture = (string)($item['PREVIEW_PICTURE']['SRC'] ?? '');
                ?>
                <article class="news-card news-card-overlay top-news-card" id="<?= $this->GetEditAreaId($item['ID']) ?>">
                    <a class="news-card-overlay__link" href="<?= $url ?>" aria-label="<?= $title ?>">
                        <?php if ($picture !== ''): ?>
                            <img class="news-card-overlay__image" src="<?= htmlspecialcharsbx($picture) ?>" width="432" height="408" loading="lazy" alt="">
                        <?php endif; ?>
                        <span class="news-card__content">
                            <span class="news-card__title"><?= $title ?></span>
                            <?php if ($text !== ''): ?>
                                <span class="news-card__text"><?= htmlspecialcharsbx($text) ?></span>
                            <?php endif; ?>
                        </span>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
