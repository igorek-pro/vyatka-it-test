<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arParams */
/** @var array $arResult */

$this->setFrameMode(true);
$displayBottomPager = ($arParams['DISPLAY_BOTTOM_PAGER'] ?? 'Y') !== 'N'
    && ($arParams['DISPLAY_BOTTOM_PAGER'] ?? true) !== false;
?>
<?php if (empty($arResult['ITEMS'])): ?>
    <p class="empty-state">Статьи пока не добавлены.</p>
<?php else: ?>
    <div class="articles-grid">
        <?php foreach ($arResult['ITEMS'] as $item): ?>
            <?php
            $this->AddEditAction($item['ID'], $item['EDIT_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_EDIT'));
            $this->AddDeleteAction($item['ID'], $item['DELETE_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_DELETE'), ['CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')]);
            $title = htmlspecialcharsbx($item['NAME']);
            $url = htmlspecialcharsbx($item['DETAIL_PAGE_URL']);
            $text = trim(html_entity_decode(strip_tags((string)($item['PREVIEW_TEXT'] ?? '')), ENT_QUOTES | ENT_HTML5, LANG_CHARSET));
            $picture = $item['PREVIEW_PICTURE']['SRC'] ?? '';
            ?>
            <article class="article-card" id="<?= $this->GetEditAreaId($item['ID']) ?>">
                <a class="article-card__link" href="<?= $url ?>">
                    <span class="article-card__media" aria-hidden="true">
                        <?php if ($picture !== ''): ?>
                            <img class="article-card__image" src="<?= htmlspecialcharsbx($picture) ?>" width="424" height="280" loading="lazy" alt="">
                        <?php endif; ?>
                    </span>
                    <span class="article-card__body">
                        <span class="article-card__title"><?= $title ?></span>
                        <?php if ($text !== ''): ?>
                            <span class="article-card__text"><?= htmlspecialcharsbx($text) ?></span>
                        <?php endif; ?>
                    </span>
                </a>
            </article>
        <?php endforeach; ?>
    </div>
    <?php if ($displayBottomPager && $arResult['NAV_STRING'] !== ''): ?>
        <div class="blog-pagination">
            <?= $arResult['NAV_STRING'] ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
