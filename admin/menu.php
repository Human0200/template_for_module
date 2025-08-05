<?php

use Bitrix\Main\Localization\Loc;

AddEventHandler('main', 'OnBuildGlobalMenu', 'addIntegrationBx24Menu');

function addIntegrationBx24Menu(&$arGlobalMenu, &$arModuleMenu)
{
    $moduleId = 'leadspace.integrationbx24';

    if ($GLOBALS['APPLICATION']->GetGroupRight($moduleId) < 'R') {
        return;
    }

    // Создаем корневой раздел "Интеграция"
    $arGlobalMenu['integration_connection'] = [
        'menu_id' => 'global_menu_integration',
        'text' => Loc::getMessage('INTEGRATION_CONNECTION_TITLE'),
        'title' => Loc::getMessage('INTEGRATION_CONNECTION_DESC'),
        'sort' => 1000, // Позиция в меню
        'items_id' => 'global_menu_integration_items',
        'icon' => 'update_menu_icon',
    ];

    // Добавляем подпункты
    $arGlobalMenu['integration_connection']['items'][$moduleId] = [
        'menu_id' => 'menu_integration_bx24',
        'text' => Loc::getMessage('INTEGRATION_BX24_MENU_TITLE'),
        'items_id' => 'menu_integration_bx24_items',
        'items' => [
            [
                'text' => Loc::getMessage('INTEGRATION_SUBMENU_AUTHORIZATION'),
                'url' => '/bitrix/admin/module_connector_admin.php?lang='.LANGUAGE_ID.'#/auth',
                'icon' => 'catalog_menu_icon',
            ],
            [
                'text' => Loc::getMessage('INTEGRATION_SUBMENU_SETTINGS_STATUS'),
                'url' => '/bitrix/admin/module_connector_admin.php?lang='.LANGUAGE_ID.'#/funnel',
                'icon' => 'catalog_menu_icon',
            ],
            [
                'text' => Loc::getMessage('INTEGRATION_SUBMENU_SYNCHRONIZATION_FIELDS'),
                'url' => '/bitrix/admin/module_connector_admin.php?lang='.LANGUAGE_ID.'#/sync',
                'icon' => 'catalog_menu_icon',
            ],
            // [
            //     'text' => Loc::getMessage('INTEGRATION_SUBMENU_LOGS'),
            //     'url' => '/bitrix/admin/module_connector_admin.php?lang='.LANGUAGE_ID.'&tab=log',
            //     'icon' => 'catalog_menu_icon',
            // ],
        ],
    ];
}

