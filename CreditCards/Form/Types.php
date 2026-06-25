<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Countries\CreditCards\Form;

use Object\Form\Wrapper\Base;

class Types extends Base
{
    public $form_link = 'cc_types';
    public $module_code = 'CC';
    public $title = 'C/C Credit Card Types Form';
    public $options = [
        'segment' => self::SEGMENT_FORM,
        'actions' => [
            'refresh' => true,
            'back' => true,
            'new' => true,
            'import' => true
        ]
    ];
    public $containers = [
        'top' => ['default_row_type' => 'grid', 'order' => 100],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900]
    ];
    public $rows = [];
    public $elements = [
        'top' => [
            'cc_type_code' => [
                'cc_type_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'cc_code', 'percent' => 95, 'required' => true, 'navigation' => true],
                'cc_type_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'cc_type_name' => [
                'cc_type_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
            'cc_type_icon' => [
                'cc_type_icon' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Icon', 'domain' => 'icon', 'null' => true, 'required' => true, 'percent' => 75],
                'cc_type_order' => ['order' => 2, 'label_name' => 'Order', 'domain' => 'order', 'null' => true, 'required' => true, 'percent' => 25],
            ],
            'cc_type_regexp' => [
                'cc_type_regexp' => ['order' => 1, 'row_order' => 400, 'label_name' => 'Regular Expression', 'domain' => 'regexp', 'null' => true, 'required' => true, 'percent' => 75],
                'cc_type_luhn_check' => ['order' => 2, 'label_name' => 'Luhn Check', 'type' => 'boolean', 'percent' => 25],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'CC Types',
        'model' => '\Numbers\Countries\CreditCards\Model\Types'
    ];
}
