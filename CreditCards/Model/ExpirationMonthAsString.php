<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Countries\CreditCards\Model;

use Object\Data;

class ExpirationMonthAsString extends Data
{
    public $module_code = 'CC';
    public $title = 'C/C Expiration Months';
    public $column_key = 'cc_expmonth_code';
    public $column_prefix = 'cc_expmonth_';
    public $orderby = [
        'cc_expmonth_order' => SORT_ASC,
    ];
    public $columns = [
        'cc_expmonth_code' => ['name' => 'Type', 'domain' => 'cc_expiration_month'],
        'cc_expmonth_name' => ['name' => 'Name', 'domain' => 'name'],
        'cc_expmonth_2digit_code' => ['name' => 'Code (2 digits)', 'domain' => 'cc_expiration_2digit'],
        'cc_expmonth_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        '1' => ['cc_expmonth_name' => '01 - January', 'cc_expmonth_2digit_code' => '01', 'cc_expmonth_order' => 100],
        '2' => ['cc_expmonth_name' => '02 - February', 'cc_expmonth_2digit_code' => '02', 'cc_expmonth_order' => 200],
        '3' => ['cc_expmonth_name' => '03 - March', 'cc_expmonth_2digit_code' => '03', 'cc_expmonth_order' => 300],
        '4' => ['cc_expmonth_name' => '04 - April', 'cc_expmonth_2digit_code' => '04', 'cc_expmonth_order' => 400],
        '5' => ['cc_expmonth_name' => '05 - May', 'cc_expmonth_2digit_code' => '05', 'cc_expmonth_order' => 500],
        '6' => ['cc_expmonth_name' => '06 - June', 'cc_expmonth_2digit_code' => '06', 'cc_expmonth_order' => 600],
        '7' => ['cc_expmonth_name' => '07 - July', 'cc_expmonth_2digit_code' => '07', 'cc_expmonth_order' => 700],
        '8' => ['cc_expmonth_name' => '08 - August', 'cc_expmonth_2digit_code' => '08', 'cc_expmonth_order' => 800],
        '9' => ['cc_expmonth_name' => '09 - September', 'cc_expmonth_2digit_code' => '09', 'cc_expmonth_order' => 900],
        '10' => ['cc_expmonth_name' => '10 - October', 'cc_expmonth_2digit_code' => '10', 'cc_expmonth_order' => 1000],
        '11' => ['cc_expmonth_name' => '11 - November', 'cc_expmonth_2digit_code' => '11', 'cc_expmonth_order' => 1100],
        '12' => ['cc_expmonth_name' => '12 - December', 'cc_expmonth_2digit_code' => '12', 'cc_expmonth_order' => 1200],
    ];
}
