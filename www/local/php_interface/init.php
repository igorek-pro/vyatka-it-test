<?php
declare(strict_types=1);

require_once __DIR__ . '/site_config.php';

if (defined('ADMIN_SECTION') && ADMIN_SECTION === true) {
    vyatkaItApplyFilemanTemplateFallback();
}

function vyatkaItApplyFilemanTemplateFallback(): void
{
    $scriptName = basename((string)($_SERVER['SCRIPT_NAME'] ?? ''));
    $filemanScripts = [
        'component_props2.php',
        'fileman_file_edit.php',
        'fileman_html_edit.php',
        'fileman_load_comp2_params.php',
        'fileman_load_templates.php',
    ];

    if (!in_array($scriptName, $filemanScripts, true)) {
        return;
    }

    $siteId = vyatkaItGetEditorSiteId();
    if ($siteId === '') {
        return;
    }

    $templateId = vyatkaItGetSiteDefaultTemplateId($siteId);
    if ($templateId === '') {
        return;
    }

    vyatkaItFillRequestValue('templateID', $templateId);
    vyatkaItFillRequestValue('template_id', $templateId);
    vyatkaItFillRequestValue('siteTemplateId', $templateId);
    vyatkaItFillRequestValue('stid', $templateId);
}

function vyatkaItGetEditorSiteId(): string
{
    $siteId = (string)($_REQUEST['site'] ?? $_REQUEST['src_site'] ?? '');

    if ($siteId === '' && defined('SITE_ID')) {
        $siteId = (string)SITE_ID;
    }

    return preg_match('/^[a-z0-9_]+$/i', $siteId) === 1 ? $siteId : '';
}

function vyatkaItGetSiteDefaultTemplateId(string $siteId): string
{
    if (!class_exists('CSite')) {
        return '';
    }

    $templates = CSite::GetTemplateList($siteId);
    while ($template = $templates->Fetch()) {
        $templateId = (string)($template['TEMPLATE'] ?? '');
        if ($templateId !== '') {
            return $templateId;
        }
    }

    return '';
}

function vyatkaItFillRequestValue(string $key, string $value): void
{
    if ((string)($_GET[$key] ?? '') !== '' || (string)($_POST[$key] ?? '') !== '') {
        return;
    }

    $_GET[$key] = $value;
    $_REQUEST[$key] = $value;
}
