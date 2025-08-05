<?php

use Bitrix\Main\Loader;

Loader::registerAutoLoadClasses('leadspace.integrationbx24', [
    'IntegrationBx24\Handlers\OrderHandler' => 'lib/Handlers/OrderHandler.php',
    'IntegrationBx24\Classes\SendBitrixApi' => 'lib/Classes/SendBitrixApi.php',
    'IntegrationBx24\Classes\Contacts\FindContact' => 'lib/Classes/contacts/FindContact.php',
    'IntegrationBx24\Classes\Deals\DealManager' => 'lib/Classes/deals/DealManager.php',
    'IntegrationBx24\Classes\Company\CompanyManager' => 'lib/Classes/company/CompanyManager.php',
    'IntegrationBx24\Classes\Cron\CronDealSync' => 'lib/Classes/Cron/CronDealSync.php',
    'IntegrationBx24\GlobalSettings' => 'lib/Classes/Settings.php',

]);
?>