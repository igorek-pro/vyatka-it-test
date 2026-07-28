<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arResult */
/** @var array $arParams */

$this->setFrameMode(true);

if (empty($arResult['ITEMS'])) {
    return;
}

$getStringProperty = static function (array $item, string $code): string {
    $value = $item['PROPERTIES'][$code]['VALUE'] ?? '';

    return is_scalar($value) ? trim((string)$value) : '';
};

$getListPropertyXmlId = static function (array $item, string $code): string {
    $xmlId = $item['PROPERTIES'][$code]['VALUE_XML_ID'] ?? '';
    $value = $item['PROPERTIES'][$code]['VALUE'] ?? '';
    $result = is_scalar($xmlId) && $xmlId !== '' ? $xmlId : $value;

    return is_scalar($result) ? strtoupper(trim((string)$result)) : '';
};

$getFilePath = static function (array $item, string $code): string {
    $fileId = (int)($item['PROPERTIES'][$code]['VALUE'] ?? 0);

    return $fileId > 0 ? (string)CFile::GetPath($fileId) : '';
};

$sanitizeCssColor = static function (string $color): string {
    $color = trim($color);

    if (
        preg_match('/^#[0-9a-f]{3,8}$/i', $color) === 1
        || preg_match('/^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}(?:\s*,\s*(?:0|1|0?\.\d+))?\s*\)$/i', $color) === 1
    ) {
        return $color;
    }

    return '';
};

$itemsCount = count($arResult['ITEMS']);
$autoplayDelay = max(0, (int)($arParams['AUTOPLAY_DELAY'] ?? 0));
?>
<section class="hero hero-slider" aria-label="Главный экран" data-slider<?= $itemsCount > 1 && $autoplayDelay > 0 ? ' data-slider-autoplay="' . $autoplayDelay . '"' : '' ?>>
    <div class="hero-slider__viewport" data-slider-viewport>
        <div class="hero-slider__track" data-slider-track>
            <?php foreach ($arResult['ITEMS'] as $index => $item): ?>
                <?php
                $this->AddEditAction($item['ID'], $item['EDIT_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_EDIT'));
                $this->AddDeleteAction($item['ID'], $item['DELETE_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_DELETE'), ['CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')]);

                $title = htmlspecialcharsbx((string)$item['NAME']);
                $lead = trim(html_entity_decode(strip_tags((string)($item['PREVIEW_TEXT'] ?? '')), ENT_QUOTES | ENT_HTML5, LANG_CHARSET));
                $label = $getStringProperty($item, 'LABEL');
                $note = $getStringProperty($item, 'NOTE');
                $bgType = $getListPropertyXmlId($item, 'BG_TYPE');
                $image = (string)($item['PREVIEW_PICTURE']['SRC'] ?? '');
                $poster = $getFilePath($item, 'BG_VIDEO_POSTER');
                $video = $getFilePath($item, 'BG_VIDEO');
                $contentTheme = $getListPropertyXmlId($item, 'CONTENT_THEME') === 'LIGHT' ? 'light' : 'dark';
                $bgTint = $sanitizeCssColor($getStringProperty($item, 'BG_TINT'));
                $buttons = (array)($item['PROPERTIES']['BUTTONS']['VALUE'] ?? []);
                $buttonUrls = (array)($item['PROPERTIES']['BUTTONS']['DESCRIPTION'] ?? []);
                $benefits = array_filter(
                    (array)($item['PROPERTIES']['BENEFITS']['VALUE'] ?? []),
                    static fn($value): bool => is_scalar($value) && trim((string)$value) !== ''
                );
                $isVideo = $bgType === 'VIDEO' && $video !== '';
                ?>
                <article class="hero-slider__slide hero-slider__slide--<?= $contentTheme ?>"<?= $bgTint !== '' ? ' style="--hero-bg-tint: ' . htmlspecialcharsbx($bgTint) . ';"' : '' ?> id="<?= $this->GetEditAreaId($item['ID']) ?>">
                    <?php if ($isVideo): ?>
                        <video class="hero-slider__media" autoplay muted loop playsinline preload="metadata"<?= $poster !== '' ? ' poster="' . htmlspecialcharsbx($poster) . '"' : '' ?> aria-hidden="true">
                            <source src="<?= htmlspecialcharsbx($video) ?>">
                        </video>
                    <?php elseif ($image !== ''): ?>
                        <img class="hero-slider__media" src="<?= htmlspecialcharsbx($image) ?>" width="1920" height="616"<?= $index === 0 ? ' loading="eager" fetchpriority="high"' : ' loading="lazy"' ?> alt="">
                    <?php endif; ?>
                    <div class="site-container hero__inner">
                        <div class="hero__content">
                            <?php if ($label !== ''): ?>
                                <p class="hero__eyebrow"><?= htmlspecialcharsbx($label) ?></p>
                            <?php endif; ?>
                            <?php if ($index === 0): ?>
                                <h1 class="hero__title"><?= $title ?></h1>
                            <?php else: ?>
                                <p class="hero__title" role="heading" aria-level="2"><?= $title ?></p>
                            <?php endif; ?>
                            <?php if ($lead !== ''): ?>
                                <p class="hero__lead"><?= htmlspecialcharsbx($lead) ?></p>
                            <?php endif; ?>
                            <?php if ($benefits !== []): ?>
                                <ul class="hero__features">
                                    <?php foreach ($benefits as $benefit): ?>
                                        <li><?= htmlspecialcharsbx(trim((string)$benefit)) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <div class="hero__actions">
                                <?php foreach ($buttons as $buttonIndex => $buttonText): ?>
                                    <?php
                                    $buttonText = trim((string)$buttonText);
                                    $buttonUrl = trim((string)($buttonUrls[$buttonIndex] ?? ''));

                                    if ($buttonText === '' || $buttonUrl === '') {
                                        continue;
                                    }

                                    $buttonClass = $buttonIndex === 0 ? 'button button--primary' : 'button button--outline';
                                    $modalId = str_starts_with($buttonUrl, '#') ? substr($buttonUrl, 1) : '';
                                    ?>
                                    <a class="<?= $buttonClass ?>" href="<?= htmlspecialcharsbx($buttonUrl) ?>"<?= $modalId !== '' ? ' data-modal-open="' . htmlspecialcharsbx($modalId) . '"' : '' ?>><?= htmlspecialcharsbx($buttonText) ?></a>
                                <?php endforeach; ?>
                                <?php if ($note !== ''): ?>
                                    <span class="hero__note"><?= htmlspecialcharsbx($note) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <?php if ($itemsCount > 1): ?>
        <div class="site-container hero-slider__nav" aria-label="Навигация по слайдам">
            <button class="slider-button" type="button" aria-label="Предыдущий слайд" data-slider-prev>
                <img src="<?= SITE_TEMPLATE_PATH ?>/assets/icons/arrow-left.svg" width="18" height="15" alt="">
            </button>
            <button class="slider-button" type="button" aria-label="Следующий слайд" data-slider-next>
                <img src="<?= SITE_TEMPLATE_PATH ?>/assets/icons/arrow-right.svg" width="18" height="15" alt="">
            </button>
        </div>
    <?php endif; ?>
</section>
