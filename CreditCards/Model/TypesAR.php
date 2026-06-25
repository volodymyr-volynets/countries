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

use Object\ActiveRecord;

class TypesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Types::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['cc_type_tenant_id','cc_type_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $cc_type_tenant_id = null {
        get => $this->cc_type_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('cc_type_tenant_id', $value);
            $this->cc_type_tenant_id = $value;
        }
    }

    /**
     * Code
     *
     *
     *
     * {domain{cc_code}}
     *
     * @var string|null Domain: cc_code Type: varchar
     */
    public string|null $cc_type_code = null {
        get => $this->cc_type_code;
        set {
            $this->setFullPkAndFilledColumn('cc_type_code', $value);
            $this->cc_type_code = $value;
        }
    }

    /**
     * Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $cc_type_name = null {
        get => $this->cc_type_name;
        set {
            $this->setFullPkAndFilledColumn('cc_type_name', $value);
            $this->cc_type_name = $value;
        }
    }

    /**
     * Icon
     *
     *
     *
     * {domain{icon}}
     *
     * @var string|null Domain: icon Type: varchar
     */
    public string|null $cc_type_icon = null {
        get => $this->cc_type_icon;
        set {
            $this->setFullPkAndFilledColumn('cc_type_icon', $value);
            $this->cc_type_icon = $value;
        }
    }

    /**
     * Regular Expression
     *
     *
     *
     * {domain{regexp}}
     *
     * @var string|null Domain: regexp Type: varchar
     */
    public string|null $cc_type_regexp = null {
        get => $this->cc_type_regexp;
        set {
            $this->setFullPkAndFilledColumn('cc_type_regexp', $value);
            $this->cc_type_regexp = $value;
        }
    }

    /**
     * Luhn Check
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $cc_type_luhn_check = 0 {
        get => $this->cc_type_luhn_check;
        set {
            $this->setFullPkAndFilledColumn('cc_type_luhn_check', $value);
            $this->cc_type_luhn_check = $value;
        }
    }

    /**
     * Order
     *
     *
     *
     * {domain{order}}
     *
     * @var int|null Domain: order Type: integer
     */
    public int|null $cc_type_order = 0 {
        get => $this->cc_type_order;
        set {
            $this->setFullPkAndFilledColumn('cc_type_order', $value);
            $this->cc_type_order = $value;
        }
    }

    /**
     * Inactive
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $cc_type_inactive = 0 {
        get => $this->cc_type_inactive;
        set {
            $this->setFullPkAndFilledColumn('cc_type_inactive', $value);
            $this->cc_type_inactive = $value;
        }
    }

    /**
     * Optimistic Lock
     *
     *
     *
     * {domain{optimistic_lock}}
     *
     * @var string|null Domain: optimistic_lock Type: timestamp
     */
    public string|null $cc_type_optimistic_lock = 'now()' {
        get => $this->cc_type_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('cc_type_optimistic_lock', $value);
            $this->cc_type_optimistic_lock = $value;
        }
    }
}
