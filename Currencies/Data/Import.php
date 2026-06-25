<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Countries\Currencies\Data;

class Import extends \Object\Import
{
    public $data = [
        'modules' => [
            'options' => [
                'pk' => ['sm_module_code'],
                'model' => '\Numbers\Backend\System\Modules\Model\Collection\Modules',
                'method' => 'save'
            ],
            'data' => [
                [
                    'sm_module_code' => 'CY',
                    'sm_module_type' => 20,
                    'sm_module_name' => 'C/Y Currency Management',
                    'sm_module_abbreviation' => 'C/Y',
                    'sm_module_icon' => 'fa-solid fa-dollar-sign',
                    'sm_module_transactions' => 0,
                    'sm_module_multiple' => 0,
                    'sm_module_activation_model' => null,
                    'sm_module_custom_activation' => false,
                    'sm_module_inactive' => 0,
                    '\Numbers\Backend\System\Modules\Model\Module\Dependencies' => []
                ]
            ]
        ],
        'features' => [
            'options' => [
                'pk' => ['sm_feature_code'],
                'model' => '\Numbers\Backend\System\Modules\Model\Collection\Module\Features',
                'method' => 'save'
            ],
            'data' => [
                [
                    'sm_feature_module_code' => 'CY',
                    'sm_feature_code' => 'CY::CURRENCIES',
                    'sm_feature_type' => 10,
                    'sm_feature_name' => 'C/M Currencies',
                    'sm_feature_icon' => 'fa-solid fa-dollar-sign',
                    'sm_feature_activation_model' => null,
                    'sm_feature_activated_by_default' => 1,
                    'sm_feature_inactive' => 0,
                    '\Numbers\Backend\System\Modules\Model\Module\Dependencies' => []
                ],
                [
                    'sm_feature_module_code' => 'CY',
                    'sm_feature_code' => 'CY::COMMON_CURRENCIES',
                    'sm_feature_type' => 30,
                    'sm_feature_name' => 'C/Y Common Currencies & Types',
                    'sm_feature_icon' => 'fa-solid fa-database',
                    'sm_feature_activation_model' => '\Numbers\Countries\Currencies\Data\Features\CommonCurrencies',
                    'sm_feature_activated_by_default' => 0,
                    'sm_feature_inactive' => 0,
                    '\Numbers\Backend\System\Modules\Model\Module\Dependencies' => [
                        [
                            'sm_mdldep_child_module_code' => 'CY',
                            'sm_mdldep_child_feature_code' => 'CY::CURRENCIES'
                        ]
                    ]
                ],
            ]
        ],
        'tasks' => [
            'options' => [
                'pk' => ['ts_task_code'],
                'model' => '\Numbers\Users\TaskScheduler\Model\Collection\Tasks',
                'method' => 'save'
            ],
            'data' => [
                [
                    'ts_task_code' => 'CY_TASK_ONLINE_RATES',
                    'ts_task_name' => 'C/Y Task Online Rates',
                    'ts_task_model' => '\Numbers\Countries\Currencies\Task\OnlineRates',
                    'ts_task_inactive' => 0,
                    '\Numbers\Users\TaskScheduler\Model\TaskParameters' => [
                        [
                            'ts_tskparam_name' => 'cy_currrate_provider_name',
                            'ts_tskparam_description' => 'Provider Code',
                            'ts_tskparam_default' => null,
                            'ts_tskparam_mandatory' => 1
                        ],
                        [
                            'ts_tskparam_name' => 'cy_currrate_currency_type',
                            'ts_tskparam_description' => 'Currency Type',
                            'ts_tskparam_default' => null,
                            'ts_tskparam_mandatory' => 1
                        ],
                        [
                            'ts_tskparam_name' => 'organization_1',
                            'ts_tskparam_description' => 'Organization 1',
                            'ts_tskparam_default' => null,
                            'ts_tskparam_mandatory' => 1
                        ],
                        [
                            'ts_tskparam_name' => 'organization_2',
                            'ts_tskparam_description' => 'Organization 2',
                            'ts_tskparam_default' => null
                        ],
                        [
                            'ts_tskparam_name' => 'organization_3',
                            'ts_tskparam_description' => 'Organization 3',
                            'ts_tskparam_default' => null
                        ],
                    ]
                ]
            ]
        ],
    ];
}
