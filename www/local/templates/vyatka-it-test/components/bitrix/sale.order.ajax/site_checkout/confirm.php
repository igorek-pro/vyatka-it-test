<?php
declare(strict_types=1);

use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @var CMain $APPLICATION */

if (!empty($arResult['ORDER'])) {
    $APPLICATION->SetTitle('Заказ оформлен');
    $APPLICATION->AddChainItem('Заказ оформлен');

    $order = $arResult['ORDER'];
    $orderDate = $order['DATE_INSERT'] instanceof \Bitrix\Main\Type\DateTime
        ? $order['DATE_INSERT']->toUserTime()->format('d.m.Y, H:i')
        : '';
    $orderPrice = isset($order['PRICE'], $order['CURRENCY'])
        ? SaleFormatCurrency((float)$order['PRICE'], (string)$order['CURRENCY'])
        : '';
    $payment = !empty($order['PAYMENT_ID']) ? ($arResult['PAYMENT'][$order['PAYMENT_ID']] ?? null) : null;
    $paymentSystem = $payment ? ($arResult['PAY_SYSTEM_LIST_BY_PAYMENT_ID'][$payment['ID']] ?? null) : null;
    ?>
    <main class="site-container order-confirmation" id="main-content">
        <?php
        $APPLICATION->IncludeComponent(
            'bitrix:breadcrumb',
            'site_breadcrumb',
            [
                'PATH' => '',
                'SITE_ID' => SITE_ID,
                'START_FROM' => '0',
                'EXCLUDE_LINKS' => ['/personal/order/'],
            ],
            false,
            ['HIDE_ICONS' => 'Y']
        );
        ?>
        <section class="order-confirmation__surface" aria-labelledby="order-confirmation-title">
            <div class="order-confirmation__intro">
                <span class="order-confirmation__icon" aria-hidden="true">
                    <img src="<?= SITE_TEMPLATE_PATH ?>/assets/icons/check-stroke-modal.svg" width="24" height="24" alt="">
                </span>
                <h1 class="order-confirmation__title" id="order-confirmation-title">Заказ оформлен</h1>
                <p class="order-confirmation__lead">Мы получили ваш заказ и скоро свяжемся с вами для подтверждения.</p>
            </div>

            <dl class="order-confirmation__details">
                <div class="order-confirmation__row">
                    <dt>Номер заказа</dt>
                    <dd><?= htmlspecialcharsbx((string)$order['ACCOUNT_NUMBER']) ?></dd>
                </div>
                <?php if ($orderDate !== ''): ?>
                    <div class="order-confirmation__row">
                        <dt>Дата оформления</dt>
                        <dd><?= htmlspecialcharsbx($orderDate) ?></dd>
                    </div>
                <?php endif; ?>
                <?php if ($orderPrice !== ''): ?>
                    <div class="order-confirmation__row order-confirmation__row--total">
                        <dt>Сумма заказа</dt>
                        <dd><?= $orderPrice ?></dd>
                    </div>
                <?php endif; ?>
            </dl>

            <?php if ($paymentSystem && ($payment['PAID'] ?? 'N') !== 'Y'): ?>
                <div class="order-confirmation__payment">
                    <h2 class="order-confirmation__payment-title">Оплата</h2>
                    <p class="order-confirmation__payment-name"><?= htmlspecialcharsbx((string)$paymentSystem['NAME']) ?></p>
                    <?php if (!empty($paymentSystem['ERROR'])): ?>
                        <p class="order-confirmation__payment-error" role="alert">Не удалось подготовить оплату. Пожалуйста, свяжитесь с нами.</p>
                    <?php elseif (!empty($paymentSystem['BUFFERED_OUTPUT'])): ?>
                        <?= $paymentSystem['BUFFERED_OUTPUT'] ?>
                    <?php elseif (!empty($paymentSystem['PAYMENT_URL'])): ?>
                        <a class="order-confirmation__payment-link" href="<?= htmlspecialcharsbx((string)$paymentSystem['PAYMENT_URL']) ?>">Перейти к оплате</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="order-confirmation__actions">
                <a class="order-confirmation__action" href="<?= htmlspecialcharsbx(SITE_DIR) ?>catalog/">Продолжить покупки</a>
            </div>
        </section>
    </main>
    <?php
    return;
}

$APPLICATION->SetTitle('Заказ не найден');
?>
<main class="site-container order-confirmation" id="main-content">
    <section class="order-confirmation__surface order-confirmation__surface--error" aria-labelledby="order-confirmation-title">
        <h1 class="order-confirmation__title" id="order-confirmation-title">Заказ не найден</h1>
        <p class="order-confirmation__lead">Не удалось получить данные заказа. Проверьте ссылку или вернитесь в каталог.</p>
        <div class="order-confirmation__actions">
            <a class="order-confirmation__action" href="<?= htmlspecialcharsbx(SITE_DIR) ?>catalog/">Перейти в каталог</a>
        </div>
    </section>
</main>
