<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$arTemplateParameters = [
    'AUTOPLAY_DELAY' => [
        'NAME' => 'Задержка автолистания, мс',
        'TYPE' => 'STRING',
        'DEFAULT' => '6000',
        'PARENT' => 'VISUAL',
    ],
];
