<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arResult */

$this->setFrameMode(true);

$title = htmlspecialcharsbx($arResult['NAME']);
$lead = trim(html_entity_decode(strip_tags((string)($arResult['PREVIEW_TEXT'] ?? '')), ENT_QUOTES | ENT_HTML5, LANG_CHARSET));
$detail = trim((string)($arResult['DETAIL_TEXT'] ?? ''));
$picture = $arResult['DETAIL_PICTURE']['SRC'] ?? ($arResult['PREVIEW_PICTURE']['SRC'] ?? '');
?>
<div class="article-content">
    <h1 class="page-title"><?= $title ?></h1>
    <?php if ($lead !== ''): ?>
        <p class="article-lead"><?= htmlspecialcharsbx($lead) ?></p>
    <?php endif; ?>
    <?php if ($picture !== ''): ?>
        <figure class="article-figure">
            <img src="<?= htmlspecialcharsbx($picture) ?>" width="1056" height="604" alt="<?= $title ?>">
            <?php if (!empty($arResult['DETAIL_PICTURE']['DESCRIPTION'])): ?>
                <figcaption><?= htmlspecialcharsbx($arResult['DETAIL_PICTURE']['DESCRIPTION']) ?></figcaption>
            <?php endif; ?>
        </figure>
    <?php endif; ?>
    <div class="article-body">
        <?php if ($detail !== ''): ?>
            <?= $arResult['DETAIL_TEXT_TYPE'] === 'html' ? $detail : nl2br(htmlspecialcharsbx($detail)) ?>
        <?php else: ?>
            <p class="empty-state">Материал готовится к публикации.</p>
        <?php endif; ?>
    </div>
</div>
