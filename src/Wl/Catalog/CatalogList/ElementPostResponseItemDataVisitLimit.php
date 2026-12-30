<?php

namespace WlSdk\Wl\Catalog\CatalogList;

class ElementPostResponseItemDataVisitLimit
{
    /**
     * The local date from which the restriction is counted, in MySQL format. Empty if it is not set.
     *
     * @var string|null
     */
    public ?string $dt_from = null;

    /**
     * The number of visits every `i_period`. Minutes where `id_limit_unit` counts time.
     *
     * @var int|null
     */
    public ?int $i_limit = null;

    /**
     * The number of periods of `id_period` in one period of the restriction.
     *
     * @var int|null
     */
    public ?int $i_period = null;

    /**
     * The limit of the rolled-over visits. Minutes where `id_limit_unit` counts time.
     *
     * @var int|null
     */
    public ?int $i_roll_over_cap = null;

    /**
     * The number of periods of `id_roll_over_expire` after which the rolled-over visits expire.
     *
     * @var int|null
     */
    public ?int $i_roll_over_expire = null;

    /**
     * The type of the cycle of the restriction. One of {@link \WlSdk\Wl\Promotion\Edit\Limit\Cycle\Sid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Promotion\Edit\Limit\Cycle\Sid
     */
    public ?int $id_limit_cycle = null;

    /**
     * The unit of the restriction (WL-97026), one of {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum}
     * constants:
     * {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} where it counts visits, {@link
     * \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} or
     * {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} where it counts time (the unit in which its limit is
     * set; `i_limit` and
     * `i_roll_over_cap` are minutes in both).
     *
     * @var int|null
     * @see \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum
     */
    public ?int $id_limit_unit = null;

    /**
     * The period of the restriction. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_period = null;

    /**
     * The period of `i_roll_over_expire`. One of {@link \WlSdk\ADurationSid} constants, `0` if it is not set.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_roll_over_expire = null;

    /**
     * `true` if the unpaid visits are paid off when the restriction resets, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_reconcile_visit = null;

    /**
     * `true` if the rolled-over visits expire, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_roll_over_expire = null;

    /**
     * `true` if the visits are rolled over upon auto-renew, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_roll_over_renew = null;

    /**
     * `true` if the visits left are rolled over to the next period, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_rollup = null;

    /**
     * `true` if the visits left can be used after the purchase option expires, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_visit_conversion = null;

    public function __construct(array $data)
    {
        $this->dt_from = isset($data['dt_from']) ? (string)$data['dt_from'] : null;
        $this->i_limit = isset($data['i_limit']) ? (int)$data['i_limit'] : null;
        $this->i_period = isset($data['i_period']) ? (int)$data['i_period'] : null;
        $this->i_roll_over_cap = isset($data['i_roll_over_cap']) ? (int)$data['i_roll_over_cap'] : null;
        $this->i_roll_over_expire = isset($data['i_roll_over_expire']) ? (int)$data['i_roll_over_expire'] : null;
        $this->id_limit_cycle = isset($data['id_limit_cycle']) ? (int)$data['id_limit_cycle'] : null;
        $this->id_limit_unit = isset($data['id_limit_unit']) ? (int)$data['id_limit_unit'] : null;
        $this->id_period = isset($data['id_period']) ? (int)$data['id_period'] : null;
        $this->id_roll_over_expire = isset($data['id_roll_over_expire']) ? (int)$data['id_roll_over_expire'] : null;
        $this->is_reconcile_visit = isset($data['is_reconcile_visit']) ? (bool)$data['is_reconcile_visit'] : null;
        $this->is_roll_over_expire = isset($data['is_roll_over_expire']) ? (bool)$data['is_roll_over_expire'] : null;
        $this->is_roll_over_renew = isset($data['is_roll_over_renew']) ? (bool)$data['is_roll_over_renew'] : null;
        $this->is_rollup = isset($data['is_rollup']) ? (bool)$data['is_rollup'] : null;
        $this->is_visit_conversion = isset($data['is_visit_conversion']) ? (bool)$data['is_visit_conversion'] : null;
    }
}
