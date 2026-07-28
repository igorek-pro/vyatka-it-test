<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

if (empty($arResult)) {
    return '';
}

$excludedLinks = array_filter(array_map(
    static fn (string $link): string => rtrim(trim($link), '/') . '/',
    (array)($arParams['EXCLUDE_LINKS'] ?? [])
));
$excludedLinks[] = rtrim(SITE_DIR, '/') . '/personal/order/';
$arResult = array_values(array_filter($arResult, static function (array $item) use ($excludedLinks): bool {
    $link = rtrim((string)($item['LINK'] ?? ''), '/') . '/';

    return !in_array($link, $excludedLinks, true);
}));
$itemSize = count($arResult);

if ($itemSize === 0) {
    return '';
}

$html = '<nav class="breadcrumbs" aria-label="Хлебные крошки"><ol class="breadcrumbs__list" itemscope itemtype="https://schema.org/BreadcrumbList">';

foreach ($arResult as $index => $item) {
    $rawTitle = (string)$item['TITLE'];
    if ($index === 0 && $rawTitle === 'Главная страница') {
        $rawTitle = 'Главная';
    }

    $title = htmlspecialcharsbx($rawTitle);
    $position = $index + 1;
    $isLast = $index === $itemSize - 1 || $item['LINK'] === '';
    $class = 'breadcrumbs__item';
    $class .= $isLast ? ' breadcrumbs__item--current' : '';
    $html .= '<li class="' . $class . '" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';

    if (!$isLast) {
        $html .= '<a href="' . htmlspecialcharsbx($item['LINK']) . '" itemprop="item"><span itemprop="name">' . $title . '</span></a>';
    } else {
        $html .= '<span itemprop="name" aria-current="page">' . $title . '</span>';
    }

    $html .= '<meta itemprop="position" content="' . $position . '"></li>';
}

$html .= '</ol></nav>';

return $html;
