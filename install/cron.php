<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';

if (!\Bitrix\Main\Loader::includeModule('leadspace.integrationbx24')) {
    die('Module not installed');
}

$result = \IntegrationBx24\Classes\Cron\CronDealSync::execute();

echo '<pre>';
print_r($result);
echo '</pre>';