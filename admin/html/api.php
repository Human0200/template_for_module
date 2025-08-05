<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

if (! defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit(json_encode([
        'success' => false,
        'error' => 'Доступ запрещен!',
    ]));
}

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Sale;
use Bitrix\Sale\Internals\OrderTable;
use IntegrationBx24\Classes\SendBitrixApi;
use IntegrationBx24\GlobalSettings;

$action = $_POST['action'] ?? '';
$params = $_POST['params'] ?? [];

if (! Loader::includeModule('leadspace.integrationbx24')) {
    echo json_encode([
        'success' => false,
        'error' => 'Модуль leadspace.integrationbx24 не установлен!',
    ]);
    exit;
}

$apiFunctions = [
    'test' => function ($params) {
        $portalDomain = Option::get(GlobalSettings::getId(), 'portal_domain');
        try {
            $result = SendBitrixApi::call('crm.dealcategory.stage.list', array_merge(['entityTypeId' => 2], $params), $portalDomain);

            return [
                'success' => true,
                'data' => $result,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'domain' => $portalDomain,
                'method' => 'crm.dealcategory.stage.list',
                'solution' => 'Check application installation and tokens',
            ];
        }
    },
    'getCategories' => function ($params) {
        $portalDomain = Option::get(GlobalSettings::getId(), 'portal_domain');
        try {
            $result = SendBitrixApi::call('crm.category.list', ['entityTypeId' => 2], $portalDomain);

            return [
                'success' => true,
                'data' => $result,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'domain' => $portalDomain,
                'method' => 'crm.category.list',
                'solution' => 'Check application installation and tokens',
            ];
        }
    },
    'getFunnel' => function () {
        $funnel = Option::get(GlobalSettings::getId(), 'funnel') ?? 0;

        return [
            'success' => true,
            'data' => $funnel,
        ];
    },
    'getStagesAndOrderStatuses' => function ($params) {
        if (! Loader::includeModule('sale')) {
            return [
                'success' => false,
                'error' => 'Sale module not installed',
            ];
        }
        $statuses = Sale\Internals\StatusLangTable::getList([
            'filter' => ['=LID' => LANGUAGE_ID],
            'select' => ['STATUS_ID', 'NAME'],
        ])->fetchAll();

        $portalDomain = Option::get(GlobalSettings::getId(), 'portal_domain');
        try {
            $result = SendBitrixApi::call('crm.dealcategory.stage.list', $params, $portalDomain);
            $options = Option::get(GlobalSettings::getId(), 'stages_mapping');

            return [
                'success' => true,
                'data' => ['bitrixStages' => $result, 'bitrix1CStages' => $statuses, 'options' => json_decode($options, 1)],
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'domain' => $portalDomain,
                'method' => 'crm.status.list',
                'solution' => 'Check application installation and tokens',
            ];
        }
    },
    'getStages' => function ($params) {
        $portalDomain = Option::get(GlobalSettings::getId(), 'portal_domain');
        try {
            $result = SendBitrixApi::call('crm.dealcategory.stage.list', $params, $portalDomain);

            return [
                'success' => true,
                'data' => $result,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'domain' => $portalDomain,
                'method' => 'crm.status.list',
                'solution' => 'Check application installation and tokens',
            ];
        }
    },
    'getOrderStatuses' => function ($params) {
        if (! Loader::includeModule('sale')) {
            return [
                'success' => false,
                'error' => 'Sale module not installed',
            ];
        }
        $statuses = Sale\Internals\StatusLangTable::getList([
            'filter' => ['=LID' => LANGUAGE_ID],
            'select' => ['STATUS_ID', 'NAME'],
        ])->fetchAll();

        return [
            'success' => true,
            'data' => $statuses,
        ];
    },
    'SaveStagesAndStatuses' => function ($params) {
        $mappedStages = $params['mapping'] ?? '';
        try {
            Option::set(GlobalSettings::getId(), 'stages_mapping', json_encode($mappedStages));

            return [
                'success' => true,
                'data' => $mappedStages,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'data' => json_encode($mappedStages),
                'params' => json_encode($params),
            ];
        }
    },
    'SaveFunnel' => function ($params) {
        $funnelId = $params['funnelId'];
        try {
            Option::set(GlobalSettings::getId(), 'funnel', $funnelId);

            return [
                'success' => true,
                'data' => $funnelId,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'data' => json_encode($funnelId),
                'params' => json_encode($params),
            ];
        }
    },
    'saveDomain' => function ($params) {
        $portalDomain = $params['domain'];
        $portalDomain = preg_replace('#^(https?://)?(www\.)?#i', '', $portalDomain);
        $portalDomain = rtrim($portalDomain, '/');

        Option::set(GlobalSettings::getId(), 'portal_domain', $portalDomain);

        return [
            'success' => true,
        ];
    },
    'getDomain' => function () {
        $domain = Option::get(GlobalSettings::getId(), 'portal_domain') ?? '';

        return [
            'success' => true,
            'data' => $domain,
        ];
    },
    'checkDomainConn' => function ($params) {
        $domain = $params['domain'];
        $domain = preg_replace('#^(https?://)?(www\.)?#i', '', $domain);
        $domain = rtrim($domain, '/');

        try {
            $createResult = SendBitrixApi::call('app.info', [], $domain);

            if (isset($createResult['error'])) {
                throw new Exception('Не удалось получить сделки');
            }

            return [
                'success' => true,
                'data' => $createResult,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage() ?? 'Не удалось подключиться к порталу',
                'data' => json_encode($domain),
                'params' => json_encode($params),
            ];
        }
    },
    'getFieldsDeals' => function () {
        $portalDomain = Option::get(GlobalSettings::getId(), 'portal_domain');
        try {
            $standartFields = SendBitrixApi::call('crm.deal.fields', ['filter' => ['LANG' => 'ru']], $portalDomain);
            $customFields = SendBitrixApi::call('crm.deal.userfield.list', ['filter' => ['LANG' => 'ru']], $portalDomain);
            $result = $standartFields + $customFields;

            return [
                'success' => true,
                'data' => $result,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'domain' => $portalDomain,
                'method' => 'crm.deal.fields',
                'solution' => 'Check application installation and tokens',
            ];
        }
    },
    'getFieldsContacts' => function () {
        $portalDomain = Option::get(GlobalSettings::getId(), 'portal_domain');
        try {
            $standartFields = SendBitrixApi::call('crm.contact.fields', ['filter' => ['LANG' => 'ru']], $portalDomain);
            $customFields = SendBitrixApi::call('crm.contact.userfield.list', ['filter' => ['LANG' => 'ru']], $portalDomain);
            $result = $standartFields + $customFields;

            return [
                'success' => true,
                'data' => $result,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'domain' => $portalDomain,
                'method' => 'crm.contact.fields',
                'solution' => 'Check application installation and tokens',
            ];
        }
    },
    'getFieldsCompanies' => function () {
        $portalDomain = Option::get(GlobalSettings::getId(), 'portal_domain');
        try {
            $standartFields = SendBitrixApi::call('crm.company.fields', ['filter' => ['LANG' => 'ru']], $portalDomain);
            $customFields = SendBitrixApi::call('crm.company.userfield.list', ['filter' => ['LANG' => 'ru']], $portalDomain);
            $result = $standartFields + $customFields;

            return [
                'success' => true,
                'data' => $result,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'domain' => $portalDomain,
                'method' => 'crm.company.fields',
                'solution' => 'Check application installation and tokens',
            ];
        }
    },
    'getFieldsProducts' => function () {
        $portalDomain = Option::get(GlobalSettings::getId(), 'portal_domain');
        try {
            $standartFields = SendBitrixApi::call('crm.product.fields', ['filter' => ['LANG' => 'ru']], $portalDomain);
            // $customFields = SendBitrixApi::call('crm.product.userfields', [], $portalDomain);
            // $result = array_merge($standartFields, $customFields);

            return [
                'success' => true,
                'data' => $standartFields,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'domain' => $portalDomain,
                'method' => 'crm.product.fields',
                'solution' => 'Check application installation and tokens',
            ];
        }
    },
    'getFieldsBus' => function () {
        $result = [
            'success' => true,
            'data' => [
                'orders' => [
                    'standard_fields' => [],
                    'custom_fields' => [],
                    'count' => 0,
                ],
                'users' => [
                    'standard_fields' => [],
                    'custom_fields' => [],
                    'count' => 0,
                ],
                'total_count' => 0,
            ],
        ];

        try {
            $connection = Bitrix\Main\Application::getConnection();
            Bitrix\Main\Loader::includeModule('sale');
            Bitrix\Main\Loader::includeModule('main');

            // 1.поля заказов
            $entity = OrderTable::getEntity();
            $fields = $entity->getFields();

            // Список важных технических полей, которые нужно оставить, несмотря на их название
            $importantTechnicalFields = [
                'USER_DESCRIPTION',  // Комментарий пользователя
                'COMMENTS',          // Комментарий к заказу
                'REASON_CANCELED',   // Причина отмены
                'REASON_MARKED',     // Причина пометки
                'REASON_UNDO_DEDUCTED', // Причина отмены отгрузки
                'DELIVERY_DOC_NUM',  // Номер документа отгрузки
                'DELIVERY_DOC_DATE', // Дата документа отгрузки
                'PAY_VOUCHER_NUM',   // Номер документа оплаты
                'PAY_VOUCHER_DATE',  // Дата документа оплаты
                'PAY_SYSTEM_NAME',
                'DELIVERY_NAME',
                'DELIVERY_ADDRESS',
                'PAY_SYSTEM_NAME'
            ];
            $specialFields = [
                'payment_name' => [
                    'title' => 'Способ оплаты',
                    'type' => 'string',
                    'is_dynamic' => true, // Помечаем как динамическое поле
                ],
                'address' => [
                    'title' => 'Адрес доставки',
                    'type' => 'string',
                    'is_dynamic' => true,
                ],
                'delivery_name' => [
                    'title' => 'Способ доставки',
                    'type' => 'string',
                    'is_dynamic' => true
                ],
                'paid' => [
                    'title' => 'Оплачен',
                    'type' => 'boolean',
                    'is_dynamic' => true
                ],
            ];

            foreach ($fields as $fieldName => $field) {
                $title = method_exists($field, 'getTitle') ? $field->getTitle() : $fieldName;


                $isImportantField = in_array($fieldName, $importantTechnicalFields);
                $isTranslatedField = $title !== strtoupper($fieldName);
                $isUserField = strpos($fieldName, 'UF_') === 0;
                $isIdField = $fieldName === 'ID';

                if ($isIdField || $isUserField || $isTranslatedField || $isImportantField) {
                    
                    $result['data']['orders']['standard_fields'][$fieldName] = [
                        'title' => $title,
                        'type' => method_exists($field, 'getDataType') ? $field->getDataType() : '',
                    ];
                    $result['data']['orders']['standard_fields'] = array_merge($result['data']['orders']['standard_fields'], $specialFields); // $result['data']['orders']['standard_fields'] + $specialFields;
                }
            }

            // Пользовательские поля заказов
            $userFields = $GLOBALS['USER_FIELD_MANAGER']->GetUserFields('ORDER');
            foreach ($userFields as $ufName => $ufData) {
                $result['data']['orders']['custom_fields'][$ufName] = [
                    'title' => $ufData['EDIT_FORM_LABEL'][LANGUAGE_ID] ?? $ufData['EDIT_FORM_LABEL'] ?? $ufName,
                    'type' => $ufData['USER_TYPE_ID'],
                    'type_description' => $ufData['USER_TYPE']['DESCRIPTION'] ?? '',
                    'is_required' => $ufData['MANDATORY'] === 'Y',
                    'is_multiple' => $ufData['MULTIPLE'] === 'Y',
                    'show_in_list' => $ufData['SHOW_IN_LIST'] === 'Y',
                    'sort' => (int) $ufData['SORT'],
                    'settings' => $ufData['SETTINGS'] ?? [],
                    'enum_values' => $ufData['USER_TYPE']['FIELDS'] ?? [],
                ];
            }

            $result['data']['orders']['count'] =
                count($result['data']['orders']['standard_fields']) +
                count($result['data']['orders']['custom_fields']);

            // 2. ьполя пользователей
            $userEntity = \Bitrix\Main\UserTable::getEntity();
            $userFields = $userEntity->getFields();

            $skipFields = ['LOGIN', 'PASSWORD', 'CONFIRM_PASSWORD', 'CHECKWORD'];

            foreach ($userFields as $fieldName => $field) {
                if (in_array($fieldName, $skipFields)) {
                    continue;
                }

                $result['data']['users']['standard_fields'][$fieldName] = [
                    'title' => method_exists($field, 'getTitle') ? $field->getTitle() : $fieldName,
                    'type' => method_exists($field, 'getDataType') ? $field->getDataType() : '',
                ];
            }

            // Пользовательские поля пользователей
            $userFields = $GLOBALS['USER_FIELD_MANAGER']->GetUserFields('USER');
            foreach ($userFields as $ufName => $ufData) {
                $result['data']['users']['custom_fields'][$ufName] = [
                    'title' => $ufData['EDIT_FORM_LABEL'][LANGUAGE_ID] ?? $ufData['EDIT_FORM_LABEL'] ?? $ufName,
                    'type' => $ufData['USER_TYPE_ID'],
                    'type_description' => $ufData['USER_TYPE']['DESCRIPTION'] ?? '',
                    'is_required' => $ufData['MANDATORY'] === 'Y',
                    'is_multiple' => $ufData['MULTIPLE'] === 'Y',
                    'show_in_list' => $ufData['SHOW_IN_LIST'] === 'Y',
                    'sort' => (int) $ufData['SORT'],
                    'settings' => $ufData['SETTINGS'] ?? [],
                    'enum_values' => $ufData['USER_TYPE']['FIELDS'] ?? [],
                ];
            }

            $result['data']['users']['count'] =
                count($result['data']['users']['standard_fields']) +
                count($result['data']['users']['custom_fields']);


            $result['data']['total_count'] =
                $result['data']['orders']['count'] +
                $result['data']['users']['count'];

            return $result;
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ];
        }
    },
    'SaveFields' => function ($params) {
        $mappedFields = $params['fieldsMapping'] ?? '';
        $bitrixContactFields = $params['bitrixContactFields'] ?? [];
        $bitrixCompanyFields = $params['bitrixCompanyFields'] ?? [];
        $bitrixOrderFields = $params['bitrixOrderFields'] ?? [];
        $bitrixDealsFields = $params['bitrixDealsFields'] ?? [];
        // $busFields = $params['busFields'];
        $titledeal = $params['titledeal'] ?? 'Заказ из интернет-магазина';

        try {
            Option::set(GlobalSettings::getId(), 'titledeal', $titledeal);
            Option::set(GlobalSettings::getId(), 'bitrix_contact_fields', json_encode($bitrixContactFields));
            Option::set(GlobalSettings::getId(), 'bitrix_company_fields', json_encode($bitrixCompanyFields));
            Option::set(GlobalSettings::getId(), 'bitrix_order_fields', json_encode($bitrixOrderFields));
            Option::set(GlobalSettings::getId(), 'bitrix_deals_fields', json_encode($bitrixDealsFields));
            // Option::set(GlobalSettings::getId(), 'bus_fields', json_encode($busFields));
            Option::set(GlobalSettings::getId(), 'fields_mapping', json_encode($mappedFields));

            return [
                'success' => true,
                'data' => $mappedFields,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'data' => json_encode($mappedFields),
                'params' => json_encode($params),
            ];
        }
    },
    'getLocalFields' => function () {
        $fields = [];
        $fields['titledeal'] = Option::get(GlobalSettings::getId(), 'titledeal') ?? '';
        $fields['bitrix_contact_fields'] = json_decode(Option::get(GlobalSettings::getId(), 'bitrix_contact_fields'), true);
        $fields['bitrix_company_fields'] = json_decode(Option::get(GlobalSettings::getId(), 'bitrix_company_fields'), true);
        $fields['bitrix_order_fields'] = json_decode(Option::get(GlobalSettings::getId(), 'bitrix_order_fields'), true);
        $fields['bitrix_deals_fields'] = json_decode(Option::get(GlobalSettings::getId(), 'bitrix_deals_fields'), true);

        return ['success' => true, 'data' => $fields];
    },
    // ... остальные функции
];

try {
    if (empty($action)) {
        throw new Exception('Action parameter is required');
    }

    if (! isset($apiFunctions[$action])) {
        throw new Exception('Invalid action');
    }

    $result = $apiFunctions[$action]($params);

    if (isset($result['success']) && $result['success']) {
        echo json_encode([
            'success' => true,
            'action' => $action,
            'data' => $result['data'] ?? null,
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'action' => $action,
            'error' => $result['error'] ?? 'Неизвестная ошибка',
            'domain' => $result['domain'] ?? null,
            'method' => $result['method'] ?? null,
            'solution' => $result['solution'] ?? null,
        ]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
    ]);
}
