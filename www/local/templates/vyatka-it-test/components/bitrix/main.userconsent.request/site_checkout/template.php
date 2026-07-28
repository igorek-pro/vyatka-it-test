<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
	die();
}

$config = \Bitrix\Main\Web\Json::encode($arResult['CONFIG']);
?>
<label data-bx-user-consent="<?= htmlspecialcharsbx($config) ?>" class="main-user-consent-request checkout-consent">
	<input class="checkout-consent__input" type="checkbox" value="Y" <?= $arParams['IS_CHECKED'] ? 'checked' : '' ?> name="<?= htmlspecialcharsbx($arParams['INPUT_NAME']) ?>">
	<span class="checkout-consent__box" aria-hidden="true"></span>
	<span class="checkout-consent__text">Даю согласие на <a href="#" class="checkout-consent__link">обработку персональных данных</a></span>
</label>
<div data-bx-template="main-user-consent-request-loader" style="display: none;">
	<div class="main-user-consent-request-popup">
		<div class="main-user-consent-request-popup-cont">
			<div data-bx-head="" class="main-user-consent-request-popup-header"></div>
			<div class="main-user-consent-request-popup-body">
				<div data-bx-loader="" class="main-user-consent-request-loader"></div>
				<div data-bx-content="" class="main-user-consent-request-popup-content">
					<div class="main-user-consent-request-popup-textarea-block">
						<div data-bx-textarea="" class="main-user-consent-request-popup-text"></div>
						<div data-bx-link="" style="display: none;" class="main-user-consent-request-popup-link"><div></div><div><a target="_blank"></a></div></div>
					</div>
					<div class="main-user-consent-request-popup-buttons">
						<span data-bx-btn-accept="" class="main-user-consent-request-popup-button main-user-consent-request-popup-button-acc">Y</span>
						<span data-bx-btn-reject="" class="main-user-consent-request-popup-button main-user-consent-request-popup-button-rej">N</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
