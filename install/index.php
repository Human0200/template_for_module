<?php

use Bitrix\Main\ModuleManager;
use Bitrix\Main\EventManager;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Config\Option;

Loc::loadMessages(__FILE__);

class leadspace_integrationbx24 extends CModule
{
    public $MODULE_ID = "module";
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME;
    public $PARTNER_URI;
    public $MODULE_GROUP_RIGHTS = 'Y';

    public function __construct()
    {
        $arModuleVersion = [];
        include(__DIR__ . '/version.php');
        $this->MODULE_VERSION = $arModuleVersion["VERSION"];
        $this->MODULE_VERSION_DATE = $arModuleVersion["VERSION_DATE"];
        $this->MODULE_NAME = GetMessage("INTEGRATION_BX24_MODULE_NAME");
        $this->MODULE_DESCRIPTION = GetMessage("INTEGRATION_BX24_MODULE_DESC");
        $this->PARTNER_NAME = GetMessage("INTEGRATION_BX24_PARTNER_NAME");
        $this->PARTNER_URI = GetMessage("INTEGRATION_BX24_PARTNER_URI");
    }

    public function InstallDB()
    {
        return true;
    }

    public function DoInstall()
    {
        global $APPLICATION;

        BXClearCache(true, '/bitrix/menu/');
        $GLOBALS['CACHE_MANAGER']->CleanDir('menu');

        if (!$this->InstallDB()) {
            $APPLICATION->ThrowException("Ошибка при установке базы данных модуля");
            return false;
        }

        if (!IsModuleInstalled($this->MODULE_ID)) {
            $this->InstallFiles();
            $this->InstallEvents();
            $this->InstallCron();
            ModuleManager::registerModule($this->MODULE_ID);

            $APPLICATION->IncludeAdminFile(
                Loc::getMessage("INTEGRATION_BX24_INSTALL_TITLE"),
                __DIR__ . '/step1.php'
            );
        }
    }

    public function DoUninstall()
    {
        global $APPLICATION;

        $this->UnInstallFiles();
        $this->UnInstallEvents();
        $this->UnInstallCron();
        ModuleManager::unRegisterModule($this->MODULE_ID);

        $APPLICATION->IncludeAdminFile(
            Loc::getMessage("INTEGRATION_BX24_UNINSTALL_TITLE"),
            __DIR__ . '/unstep1.php'
        );
    }

public function InstallFiles()
{
    CopyDirFiles(
        __DIR__ . '/../admin',  
        $_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin',  
        true,    
        true    
    );

    return true;
}

public function UnInstallFiles()
{
    
    $moduleAdminDir = basename(__DIR__ . '/../admin');
    
    
    DeleteDirFilesEx('/bitrix/admin/' . $moduleAdminDir);
    

    if (is_dir($_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin/' . $moduleAdminDir)) {
        @rmdir($_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin/' . $moduleAdminDir);
    }

    return true;
}

    public function InstallEvents()
    {
        $eventManager = EventManager::getInstance();

        $eventManager->registerEventHandler(
            'sale',
            'OnSaleOrderSaved',
            $this->MODULE_ID,
            '\\IntegrationBx24\\Handlers\\OrderHandler',
            'onOrderCreateOrUpdate'
        );

        return true;
    }

    public function UnInstallEvents()
    {
        $eventManager = EventManager::getInstance();

        // $eventManager->unRegisterEventHandler(
        //     'sale',
        //     'OnSaleOrderSaved',
        //     $this->MODULE_ID,
        //     '\\IntegrationBx24\\Handlers\\OrderHandler',
        //     'onOrderCreateOrUpdate'
        // );

        return true;
    }

  public function InstallCron()
    {

        // Добавляем cron задачу
        // CAgent::AddAgent(
        //     "\\IntegrationBx24\\Classes\\Cron\\CronDealSync::execute();", // Команда для выполнения
        //     "leadspace.integrationbx24",                      // Модуль
        //     "N",                                  // Не повторять при ошибке
        //     45,                                // Интервал 
        //     "",                                    // Дата первой проверки
        //     "Y",                                   // Активность
        //     "",                                   // Дата следующего запуска
        //     30                                    // Приоритет
        // );

        return true;
    }

    public function UnInstallCron()
    {
        // Удаляем все агенты модуля
        CAgent::RemoveModuleAgents($this->MODULE_ID);
        return true;
    }
}

