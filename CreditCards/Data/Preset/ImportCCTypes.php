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

class ImportCCTypes extends Import
{
    public $data = [
        'template_fields' => [
            'options' => [
                'pk' => ['cc_type_tenant_id', 'cc_type_code'],
                'model' => '\Numbers\Countries\CreditCards\Model\Types',
                'method' => 'save'
            ],
            'data' => [
                [
                    'cc_type_tenant_id' => null,
                    'cc_type_code' => 'VISA',
                    'cc_type_name' => 'Visa',
                    'cc_type_icon' => 'fa-brands fa-cc-visa',
                    'cc_type_regexp' => '/^4[0-9]{12}([0-9]{3})?$/',
                    'cc_type_luhn_check' => 1,
                    'cc_type_order' => 100,
                    'cc_type_inactive' => 0
                ],
                [
                    'cc_type_tenant_id' => null,
                    'cc_type_code' => 'MASTERCARD',
                    'cc_type_name' => 'Mastercard',
                    'cc_type_icon' => 'fa-brands fa-cc-mastercard',
                    'cc_type_regexp' => '/^5[1-5][0-9]{14}$/',
                    'cc_type_luhn_check' => 1,
                    'cc_type_order' => 200,
                    'cc_type_inactive' => 0
                ],
                [
                    'cc_type_tenant_id' => null,
                    'cc_type_code' => 'AMEX',
                    'cc_type_name' => 'American Express',
                    'cc_type_icon' => 'fa-brands fa-cc-amex',
                    'cc_type_regexp' => '/^3[47][0-9]{13}$/',
                    'cc_type_luhn_check' => 1,
                    'cc_type_order' => 300,
                    'cc_type_inactive' => 0
                ],
                [
                    'cc_type_tenant_id' => null,
                    'cc_type_code' => 'DINERS_CLUB',
                    'cc_type_name' => 'Diners Club',
                    'cc_type_icon' => 'fa-brands fa-cc-diners-club',
                    'cc_type_regexp' => '/^3(0[0-5]|[68][0-9])[0-9]{11}$/',
                    'cc_type_luhn_check' => 1,
                    'cc_type_order' => 400,
                    'cc_type_inactive' => 0
                ],
                [
                    'cc_type_tenant_id' => null,
                    'cc_type_code' => 'DISCOVER',
                    'cc_type_name' => 'Discover',
                    'cc_type_icon' => 'fa-brands fa-cc-discover',
                    'cc_type_regexp' => '/^6011[0-9]{12}$/',
                    'cc_type_luhn_check' => 1,
                    'cc_type_order' => 500,
                    'cc_type_inactive' => 0
                ],
                [
                    'cc_type_tenant_id' => null,
                    'cc_type_code' => 'JCB',
                    'cc_type_name' => 'JCB',
                    'cc_type_icon' => 'fa-brands fa-cc-jcb',
                    'cc_type_regexp' => '/^(3[0-9]{4}|2131|1800)[0-9]{11}$/',
                    'cc_type_luhn_check' => 1,
                    'cc_type_order' => 600,
                    'cc_type_inactive' => 0
                ]
            ],
        ],
    ];
}
