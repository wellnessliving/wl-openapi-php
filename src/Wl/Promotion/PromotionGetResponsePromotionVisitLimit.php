<?php

namespace WlSdk\Wl\Promotion;

class PromotionGetResponsePromotionVisitLimit
{
    /**
     * The number of visits that the client can use in the period. Minutes where `id_limit_unit` is a unit of
     * time.
     *
     * @var int|null
     */
    public ?int $i_limit = null;

    /**
     * The length of the period: the number of `id_period` units.
     *
     * @var int|null
     */
    public ?int $i_period = null;

    /**
     * The largest number of rolled-over visits that a client can hold at one time, in the unit of `i_limit`.
     * `0` if there is no cap.
     *
     * @var int|null
     */
    public ?int $i_roll_over_cap = null;

    /**
     * The number of `id_roll_over_expire` units after which the rolled-over visits that are not used are lost.
     * `0` if they do not expire.
     *
     * @var int|null
     */
    public ?int $i_roll_over_expire = null;

    /**
     * Where a period of the restriction starts: at the start of the calendar cycle or of the payment cycle.
     * One of {@link \WlSdk\Wl\Promotion\Edit\Limit\Cycle\Sid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Promotion\Edit\Limit\Cycle\Sid
     */
    public ?int $id_limit_cycle = null;

    /**
     * The unit that the restriction counts. One of {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} cases.
     * For minutes and for hours
     * `i_limit` and `i_roll_over_cap` are minutes, also where staff set the restriction in hours.
     *
     * @var int|null
     * @see \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum
     */
    public ?int $id_limit_unit = null;

    /**
     * The unit of the period. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_period = null;

    /**
     * The unit of `i_roll_over_expire`. One of {@link \WlSdk\ADurationSid} constants.
     * `0` if the rolled-over visits do not expire.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_roll_over_expire = null;

    /**
     * `true` if the rolled-over visits expire after `i_roll_over_expire` units, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_roll_over_expire = null;

    /**
     * `true` if clients can use the rolled-over visits during a hold, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_roll_over_hold = null;

    /**
     * `true` if the rolled-over visits are kept when the Purchase Option renews, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_roll_over_renew = null;

    /**
     * `true` if the visits that are not used in a period are rolled over, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_rollup = null;

    public function __construct(array $data)
    {
        $this->i_limit = isset($data['i_limit']) ? (int)$data['i_limit'] : null;
        $this->i_period = isset($data['i_period']) ? (int)$data['i_period'] : null;
        $this->i_roll_over_cap = isset($data['i_roll_over_cap']) ? (int)$data['i_roll_over_cap'] : null;
        $this->i_roll_over_expire = isset($data['i_roll_over_expire']) ? (int)$data['i_roll_over_expire'] : null;
        $this->id_limit_cycle = isset($data['id_limit_cycle']) ? (int)$data['id_limit_cycle'] : null;
        $this->id_limit_unit = isset($data['id_limit_unit']) ? (int)$data['id_limit_unit'] : null;
        $this->id_period = isset($data['id_period']) ? (int)$data['id_period'] : null;
        $this->id_roll_over_expire = isset($data['id_roll_over_expire']) ? (int)$data['id_roll_over_expire'] : null;
        $this->is_roll_over_expire = isset($data['is_roll_over_expire']) ? (bool)$data['is_roll_over_expire'] : null;
        $this->is_roll_over_hold = isset($data['is_roll_over_hold']) ? (bool)$data['is_roll_over_hold'] : null;
        $this->is_roll_over_renew = isset($data['is_roll_over_renew']) ? (bool)$data['is_roll_over_renew'] : null;
        $this->is_rollup = isset($data['is_rollup']) ? (bool)$data['is_rollup'] : null;
    }
}
