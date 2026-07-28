<?php
declare(strict_types=1);

use Bitrix\Main\Loader;
use Bitrix\Main\UserConsent\Internals\AgreementTable;
use Bitrix\Catalog\StoreTable;

const VYATKA_IT_CONTACT_CONSENT_CODE = 'contact_personal_data';
const VYATKA_IT_CONTACT_CONSENT_URL = '/privacy/';
const VYATKA_IT_CONTACT_STORE_CODE = 'main_store';

function vyatkaItGetIblockId(string $type, string $code): int
{
    static $cache = [];

    $cacheKey = $type . ':' . $code;

    if (array_key_exists($cacheKey, $cache)) {
        return $cache[$cacheKey];
    }

    if (!Loader::includeModule('iblock')) {
        $cache[$cacheKey] = 0;

        return 0;
    }

    $iblock = CIBlock::GetList([], [
        'TYPE' => $type,
        'CODE' => $code,
        'CHECK_PERMISSIONS' => 'N',
    ])->Fetch();

    $cache[$cacheKey] = is_array($iblock) ? (int)$iblock['ID'] : 0;

    return $cache[$cacheKey];
}

function vyatkaItGetAgreementByCode(string $code): ?array
{
    if (!Loader::includeModule('main')) {
        return null;
    }

    $agreement = AgreementTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'SECURITY_CODE', 'URL'],
        'filter' => [
            '=CODE' => $code,
            '=ACTIVE' => 'Y',
        ],
        'limit' => 1,
    ])->fetch();

    return is_array($agreement) ? $agreement : null;
}

function vyatkaItGetContactConsentAgreement(): ?array
{
    return vyatkaItGetAgreementByCode(VYATKA_IT_CONTACT_CONSENT_CODE);
}

function vyatkaItGetContactConsentAgreementId(): int
{
    $agreement = vyatkaItGetContactConsentAgreement();

    return $agreement ? (int)$agreement['ID'] : 0;
}

/**
 * Returns the store used as the public contact point and pickup location.
 *
 * The values are managed in Catalog > Stores, rather than duplicated in page
 * templates or map embeds.
 */
function vyatkaItGetContactStore(): ?array
{
    static $store = null;
    static $loaded = false;

    if ($loaded) {
        return $store;
    }

    $loaded = true;

    if (!Loader::includeModule('catalog')) {
        return null;
    }

    $store = StoreTable::getList([
        'select' => ['ID', 'TITLE', 'ADDRESS', 'GPS_N', 'GPS_S', 'PHONE', 'SCHEDULE'],
        'filter' => [
            '=ACTIVE' => 'Y',
            '=CODE' => VYATKA_IT_CONTACT_STORE_CODE,
        ],
        'limit' => 1,
    ])->fetch();

    return is_array($store) ? $store : null;
}
