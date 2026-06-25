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

use Object\Table;

class Types extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'CC';
    public $title = 'C/C Types';
    public $name = 'cc_types';
    public $pk = ['cc_type_tenant_id', 'cc_type_code'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'cc_type_';
    public $columns = [
        'cc_type_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'cc_type_code' => ['name' => 'Code', 'domain' => 'cc_code'],
        'cc_type_name' => ['name' => 'Name', 'domain' => 'name'],
        'cc_type_icon' => ['name' => 'Icon', 'domain' => 'icon', 'null' => true],
        'cc_type_regexp' => ['name' => 'Regular Expression', 'domain' => 'regexp', 'null' => true],
        'cc_type_luhn_check' => ['name' => 'Luhn Check', 'type' => 'boolean'],
        'cc_type_order' => ['name' => 'Order', 'domain' => 'order', 'default' => 0],
        'cc_type_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'cc_types_pk' => ['type' => 'pk', 'columns' => ['cc_type_tenant_id', 'cc_type_code']]
    ];
    public $indexes = [
        'cc_types_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['cc_type_name', 'cc_type_code']]
    ];
    public $history = false;
    public $audit = false;
    public $optimistic_lock = true;
    public $options_map = [
        'cc_type_name' => 'name',
        'cc_type_code' => 'name',
        'cc_type_icon' => 'icon_class',
        'cc_type_inactive' => 'inactive',
    ];
    public $options_active = [
        'cc_type_inactive' => 0
    ];
    public const selectOptionsActive = '\Numbers\Countries\CreditCards\Model\Types::optionsActive';
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = true;
    public $cache_tags = [];
    public $cache_memory = true;

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
