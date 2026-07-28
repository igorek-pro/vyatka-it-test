<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
	die();
}

\Bitrix\Main\Page\Asset::getInstance()->addCss('/bitrix/components/bitrix/main.userconsent.request/templates/.default/user_consent.css');
\Bitrix\Main\Page\Asset::getInstance()->addJs('/bitrix/components/bitrix/main.userconsent.request/templates/.default/user_consent.js');
CUtil::InitJSCore(array('popup', 'ajax'));
