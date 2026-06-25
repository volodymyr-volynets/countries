<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Countries\CreditCards\Data\Preset;

use Object\Import;

class Presets extends Import
{
    public $data = [
        'presets' => [
            'options' => [
                'pk' => ['um_imppreset_id'],
                'model' => '\Numbers\Users\Users\Model\Import\Presets',
                'method' => 'save'
            ],
            'data' => [
                [
                    'um_imppreset_id' => '::id::C0_CC_Types',
                    'um_imppreset_code' => 'C0_CC_Types',
                    'um_imppreset_name' => 'C/C Credit Card Types',
                    'um_imppreset_module_code' => 'CC',
                    'um_imppreset_sm_model_id' => '::id::\Numbers\Countries\CreditCards\Model\Types',
                    'um_imppreset_sm_model_code' => '\Numbers\Countries\CreditCards\Model\Types',
                    'um_imppreset_activation_method' => '\Numbers\Countries\CreditCards\Data\Preset\ImportCCTypes',
                    'um_imppreset_inactive' => 0,
                ],
            ]
        ],
    ];
}
