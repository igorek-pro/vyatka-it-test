<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$this->setFrameMode(true);
$sections = array_slice($arResult['SECTIONS'] ?? [], 0, 4);
?>
<?php if (empty($sections)): ?>
    <p class="empty-state">Разделы каталога пока не добавлены.</p>
<?php else: ?>
    <div class="catalog-category-grid home-catalog__grid">
        <?php foreach ($sections as $section): ?>
            <?php
            $this->AddEditAction(
                $section['ID'],
                $section['EDIT_LINK'] ?? '',
                CIBlock::GetArrayByID($section['IBLOCK_ID'], 'SECTION_EDIT')
            );
            $this->AddDeleteAction(
                $section['ID'],
                $section['DELETE_LINK'] ?? '',
                CIBlock::GetArrayByID($section['IBLOCK_ID'], 'SECTION_DELETE'),
                ['CONFIRM' => GetMessage('CT_BCSL_ELEMENT_DELETE_CONFIRM')]
            );

            $title = htmlspecialcharsbx((string)$section['NAME']);
            $url = htmlspecialcharsbx((string)$section['SECTION_PAGE_URL']);
            $description = trim(html_entity_decode(strip_tags((string)($section['DESCRIPTION'] ?? '')), ENT_QUOTES | ENT_HTML5, LANG_CHARSET));
            $picture = null;

            if (!empty($section['PICTURE']['ID'])) {
                $picture = CFile::ResizeImageGet(
                    (int)$section['PICTURE']['ID'],
                    ['width' => 260, 'height' => 260],
                    BX_RESIZE_IMAGE_PROPORTIONAL,
                    true
                );
            } elseif (!empty($section['PICTURE']['SRC'])) {
                $picture = [
                    'src' => (string)$section['PICTURE']['SRC'],
                    'width' => (int)($section['PICTURE']['WIDTH'] ?? 260),
                    'height' => (int)($section['PICTURE']['HEIGHT'] ?? 260),
                ];
            }
            ?>
            <article class="catalog-category-card" id="<?= $this->GetEditAreaId($section['ID']) ?>">
                <a class="catalog-category-card__link" href="<?= $url ?>" aria-label="<?= $title ?>">
                    <span class="catalog-category-card__body">
                        <span class="catalog-category-card__title"><?= $title ?></span>
                        <?php if ($description !== ''): ?>
                            <span class="catalog-category-card__text"><?= htmlspecialcharsbx($description) ?></span>
                        <?php endif; ?>
                        <span class="catalog-category-card__more">
                            <span>Перейти</span>
                            <img src="<?= SITE_TEMPLATE_PATH ?>/assets/icons/catalog-arrow-right-fill.svg" width="18" height="15" alt="">
                        </span>
                    </span>
                    <span class="catalog-category-card__media" aria-hidden="true">
                        <?php if (is_array($picture) && !empty($picture['src'])): ?>
                            <img
                                src="<?= htmlspecialcharsbx((string)$picture['src']) ?>"
                                width="<?= (int)($picture['width'] ?? 260) ?>"
                                height="<?= (int)($picture['height'] ?? 260) ?>"
                                loading="lazy"
                                alt=""
                            >
                        <?php endif; ?>
                    </span>
                </a>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
