<?php

namespace WlSdk\Wl\Promotion\Index;

class PromotionIndexGetResponsePromotionVisitLimit
{
    /**
     * The quantity of sessions every `i_period`. Minutes where `id_limit_unit` counts time.
     *
     * @var int|null
     */
    public ?int $i_limit = null;

    /**
     * The duration of the time period. This depends on a key of `a_visit_limit` array.
     *
     * @var int|null
     */
    public ?int $i_period = null;

    /**
     * The limit number of rollover sessions. Minutes where `id_limit_unit` counts time.
     *
     * @var int|null
     */
    public ?int $i_roll_over_cap = null;

    /**
     * The duration of the time period after which rolled over session will expire.
     *
     * @var int|null
     */
    public ?int $i_roll_over_expire = null;

    /**
     * The type of `i_roll_over_expire`.
     * One of {@link \WlSdk\ADurationSid} contantant.
     * This can only be: <ul>
     *     <li>{@link \WlSdk\ADurationSid}</li>
     *     <li>{@link \WlSdk\ADurationSid}</li>
     *     <li>{@link \WlSdk\ADurationSid}</li>
     *     <li>{@link \WlSdk\ADurationSid}</li>
     * </ul>
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_roll_over_expire = null;

    /**
     * The type of the limit cycle {@link \WlSdk\Wl\Promotion\Edit\Limit\Cycle\Sid}.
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
     * Determines whether to reconcile unpaid sessions on restrictions reset.
     *
     * @var bool|null
     */
    public ?bool $is_reconcile_visit = null;

    /**
     * Determines if the rolled over session is expired.
     *
     * @var bool|null
     */
    public ?bool $is_roll_over_expire = null;

    /**
     * Determines whether to rollover sessions upon auto-renew.
     *
     * @var bool|null
     */
    public ?bool $is_roll_over_renew = null;

    /**
     * Determines Whether to rollover sessions.
     *
     * @var bool|null
     */
    public ?bool $is_rollup = null;

    /**
     * Determines whether to convert remaining visits.
     *
     * @var bool|null
     */
    public ?bool $is_visit_conversion = null;

    public function __construct(array $data)
    {
        $this->i_limit = isset($data['i_limit']) ? (int)$data['i_limit'] : null;
        $this->i_period = isset($data['i_period']) ? (int)$data['i_period'] : null;
        $this->i_roll_over_cap = isset($data['i_roll_over_cap']) ? (int)$data['i_roll_over_cap'] : null;
        $this->i_roll_over_expire = isset($data['i_roll_over_expire']) ? (int)$data['i_roll_over_expire'] : null;
        $this->id_roll_over_expire = isset($data['id_roll_over_expire']) ? (int)$data['id_roll_over_expire'] : null;
        $this->id_limit_cycle = isset($data['id_limit_cycle']) ? (int)$data['id_limit_cycle'] : null;
        $this->id_limit_unit = isset($data['id_limit_unit']) ? (int)$data['id_limit_unit'] : null;
        $this->is_reconcile_visit = isset($data['is_reconcile_visit']) ? (bool)$data['is_reconcile_visit'] : null;
        $this->is_roll_over_expire = isset($data['is_roll_over_expire']) ? (bool)$data['is_roll_over_expire'] : null;
        $this->is_roll_over_renew = isset($data['is_roll_over_renew']) ? (bool)$data['is_roll_over_renew'] : null;
        $this->is_rollup = isset($data['is_rollup']) ? (bool)$data['is_rollup'] : null;
        $this->is_visit_conversion = isset($data['is_visit_conversion']) ? (bool)$data['is_visit_conversion'] : null;
    }
}
