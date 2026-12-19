<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Countries\Currencies\Model;

use Object\ActiveRecord;

class RatesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Rates::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['cy_currrate_tenant_id','cy_currrate_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $cy_currrate_tenant_id = null {
        get => $this->cy_currrate_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('cy_currrate_tenant_id', $value);
            $this->cy_currrate_tenant_id = $value;
        }
    }

    /**
     * Rate #
     *
     *
     *
     * {domain{currency_rate_id_sequence}}
     *
     * @var int|null Domain: currency_rate_id_sequence Type: bigserial
     */
    public int|null $cy_currrate_id = null {
        get => $this->cy_currrate_id;
        set {
            $this->setFullPkAndFilledColumn('cy_currrate_id', $value);
            $this->cy_currrate_id = $value;
        }
    }

    /**
     * Datetime
     *
     *
     *
     *
     *
     * @var string|null Type: datetime
     */
    public string|null $cy_currrate_datetime = null {
        get => $this->cy_currrate_datetime;
        set {
            $this->setFullPkAndFilledColumn('cy_currrate_datetime', $value);
            $this->cy_currrate_datetime = $value;
        }
    }

    /**
     * Type
     *
     *
     *
     * {domain{currency_type}}
     *
     * @var string|null Domain: currency_type Type: varchar
     */
    public string|null $cy_currrate_currency_type = null {
        get => $this->cy_currrate_currency_type;
        set {
            $this->setFullPkAndFilledColumn('cy_currrate_currency_type', $value);
            $this->cy_currrate_currency_type = $value;
        }
    }

    /**
     * Source Currency
     *
     *
     *
     * {domain{currency_code}}
     *
     * @var string|null Domain: currency_code Type: char
     */
    public string|null $cy_currrate_source_currency_code = null {
        get => $this->cy_currrate_source_currency_code;
        set {
            $this->setFullPkAndFilledColumn('cy_currrate_source_currency_code', $value);
            $this->cy_currrate_source_currency_code = $value;
        }
    }

    /**
     * Home Currency
     *
     *
     *
     * {domain{currency_code}}
     *
     * @var string|null Domain: currency_code Type: char
     */
    public string|null $cy_currrate_home_currency_code = null {
        get => $this->cy_currrate_home_currency_code;
        set {
            $this->setFullPkAndFilledColumn('cy_currrate_home_currency_code', $value);
            $this->cy_currrate_home_currency_code = $value;
        }
    }

    /**
     * Rate
     *
     *
     *
     * {domain{currency_rate}}
     *
     * @var mixed Domain: currency_rate Type: bcnumeric
     */
    public mixed $cy_currrate_rate = '1.00000000' {
        get => $this->cy_currrate_rate;
        set {
            $this->setFullPkAndFilledColumn('cy_currrate_rate', $value);
            $this->cy_currrate_rate = $value;
        }
    }

    /**
     * Provider Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $cy_currrate_provider_name = null {
        get => $this->cy_currrate_provider_name;
        set {
            $this->setFullPkAndFilledColumn('cy_currrate_provider_name', $value);
            $this->cy_currrate_provider_name = $value;
        }
    }

    /**
     * Module Code
     *
     *
     *
     * {domain{module_code}}
     *
     * @var string|null Domain: module_code Type: char
     */
    public string|null $cy_currrate_assignee_module_code = null {
        get => $this->cy_currrate_assignee_module_code;
        set {
            $this->setFullPkAndFilledColumn('cy_currrate_assignee_module_code', $value);
            $this->cy_currrate_assignee_module_code = $value;
        }
    }

    /**
     * Assignee User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $cy_currrate_assignee_um_user_id = null {
        get => $this->cy_currrate_assignee_um_user_id;
        set {
            $this->setFullPkAndFilledColumn('cy_currrate_assignee_um_user_id', $value);
            $this->cy_currrate_assignee_um_user_id = $value;
        }
    }

    /**
     * Assignee Reference
     *
     *
     *
     * {domain{reference}}
     *
     * @var string|null Domain: reference Type: varchar
     */
    public string|null $cy_currrate_assignee_reference = null {
        get => $this->cy_currrate_assignee_reference;
        set {
            $this->setFullPkAndFilledColumn('cy_currrate_assignee_reference', $value);
            $this->cy_currrate_assignee_reference = $value;
        }
    }

    /**
     * Assignee Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $cy_currrate_assignee_name = null {
        get => $this->cy_currrate_assignee_name;
        set {
            $this->setFullPkAndFilledColumn('cy_currrate_assignee_name', $value);
            $this->cy_currrate_assignee_name = $value;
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
    public int|null $cy_currrate_inactive = 0 {
        get => $this->cy_currrate_inactive;
        set {
            $this->setFullPkAndFilledColumn('cy_currrate_inactive', $value);
            $this->cy_currrate_inactive = $value;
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
    public string|null $cy_currrate_optimistic_lock = 'now()' {
        get => $this->cy_currrate_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('cy_currrate_optimistic_lock', $value);
            $this->cy_currrate_optimistic_lock = $value;
        }
    }
}
