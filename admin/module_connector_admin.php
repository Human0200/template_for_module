<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_admin_before.php';

if (! defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit();
}

use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

\Bitrix\Main\UI\Extension::load('ui.jquery');

if (! Loader::includeModule('main')) {
    $_SESSION['ADMIN_ERROR'] = 'Не удалось подключить модуль "main"';
    LocalRedirect('/bitrix/admin/module_connector_admin.php?lang='.LANGUAGE_ID);
}

Loc::loadMessages(__FILE__);

if (! $USER->IsAdmin()) {
    $APPLICATION->AuthForm(Loc::getMessage('ACCESS_DENIED'));
}

$moduleId = 'leadspace.integrationbx24';
$currentPage = '/bitrix/admin/module_connector_admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_bitrix_sessid()) {
    if (isset($_POST['save'])) {
        $portalDomain = trim($_POST['portal_domain']);
        $portalDomain = preg_replace('#^(https?://)?(www\.)?#i', '', $portalDomain);
        $portalDomain = rtrim($portalDomain, '/');

        if (! preg_match('/^([a-z0-9-]+\.)?[a-z0-9-]+\.[a-z]{2,}$/i', $portalDomain)) {
            $_SESSION['ADMIN_ERROR'] = Loc::getMessage('INVALID_DOMAIN');
        } else {
            Option::set($moduleId, 'portal_domain', $portalDomain);
            $_SESSION['ADMIN_SUCCESS'] = true;
        }

        LocalRedirect($currentPage.'?lang='.LANGUAGE_ID);
    }
}

$savedPortalDomain = Option::get($moduleId, 'portal_domain', '');

$APPLICATION->SetTitle(Loc::getMessage('PORTAL_SETTINGS_TITLE'));
require_once $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_admin_after.php';

if (isset($_SESSION['ADMIN_ERROR'])) {
    CAdminMessage::ShowMessage([
        'MESSAGE' => $_SESSION['ADMIN_ERROR'],
        'TYPE' => 'ERROR',
    ]);
    unset($_SESSION['ADMIN_ERROR']);
} elseif (isset($_SESSION['ADMIN_SUCCESS'])) {
    CAdminMessage::ShowMessage([
        'MESSAGE' => Loc::getMessage('SETTINGS_SAVED'),
        'TYPE' => 'OK',
    ]);
    unset($_SESSION['ADMIN_SUCCESS']);
}
?>
<script type="module" crossorigin src="html/assets/index.js"></script>
<div id="app"></div>
<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/epilog_admin.php';
