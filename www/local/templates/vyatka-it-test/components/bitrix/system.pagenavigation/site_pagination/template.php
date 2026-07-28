<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arResult */

$pageCount = (int)$arResult['NavPageCount'];
$currentPage = (int)$arResult['NavPageNomer'];

if ($pageCount <= 1) {
    return;
}

$navQueryString = $arResult['NavQueryString'] !== '' ? '&' . $arResult['NavQueryString'] : '';
$pageParam = 'PAGEN_' . $arResult['NavNum'];
$makeUrl = static function (int $page) use ($arResult, $pageParam, $navQueryString): string {
    if ($page <= 1) {
        return htmlspecialcharsbx($arResult['sUrlPath'] . ($arResult['NavQueryString'] !== '' ? '?' . $arResult['NavQueryString'] : ''));
    }

    return htmlspecialcharsbx($arResult['sUrlPath'] . '?' . $pageParam . '=' . $page . $navQueryString);
};

$pages = [];

if ($pageCount <= 7) {
    $pages = range(1, $pageCount);
} elseif ($currentPage <= 4) {
    $pages = [1, 2, 3, 4, 5, 'dots', $pageCount];
} elseif ($currentPage >= $pageCount - 3) {
    $pages = [1, 'dots', $pageCount - 4, $pageCount - 3, $pageCount - 2, $pageCount - 1, $pageCount];
} else {
    $pages = [1, 'dots', $currentPage - 1, $currentPage, $currentPage + 1, 'dots', $pageCount];
}

$arrowIcon = SITE_TEMPLATE_PATH . '/assets/icons/arrow-right-fill.svg';
?>
<nav class="pagination" aria-label="Постраничная навигация">
    <?php foreach ($pages as $page): ?>
        <?php if ($page === 'dots'): ?>
            <span class="pagination__item pagination__item--dots" aria-hidden="true">..</span>
        <?php elseif ($page === $currentPage): ?>
            <span class="pagination__item is-current" aria-current="page"><?= (int)$page ?></span>
        <?php else: ?>
            <a class="pagination__item" href="<?= $makeUrl((int)$page) ?>"><?= (int)$page ?></a>
        <?php endif; ?>
    <?php endforeach; ?>
    <?php if ($currentPage < $pageCount): ?>
        <a class="pagination__item pagination__item--next" href="<?= $makeUrl($currentPage + 1) ?>" aria-label="Следующая страница">
            <img src="<?= htmlspecialcharsbx($arrowIcon) ?>" width="18" height="15" alt="">
        </a>
    <?php endif; ?>
</nav>
