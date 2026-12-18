<?php

namespace WlSdk\Wl\Reception\Application;

class ReceptionSchedulePostResponseConfirmationDataPaymentRestrict
{
    /**
     * The count of possible visits. Minutes where `id_limit_unit` counts time.
     *
     * @var int|null
     */
    public ?int $i_limit = null;

    /**
     * The count of remaining visits. Minutes where `id_limit_unit` counts time.
     *
     * @var int|null
     */
    public ?int $i_remain = null;

    /**
     * The unit of `i_limit` and `i_remain`, one of {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum}
     * constants:
     * {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} where the restriction counts visits, {@link
     * \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} or
     * {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} where it counts time (the unit in which its limit is
     * set; `i_limit` and
     * `i_remain` are minutes in both).
     *
     * @var int|null
     * @see \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum
     */
    public ?int $id_limit_unit = null;

    /**
     * The whole minutes left of a restriction counting time, `0` where more time was used than allowed.
     * `null` where the restriction counts visits.
     *
     * @var int|null
     */
    public ?int $i_remain_minute = null;

    /**
     * The calendar period name.
     *
     * @var string|null
     */
    public ?string $s_date = null;

    public function __construct(array $data)
    {
        $this->i_limit = isset($data['i_limit']) ? (int)$data['i_limit'] : null;
        $this->i_remain = isset($data['i_remain']) ? (int)$data['i_remain'] : null;
        $this->id_limit_unit = isset($data['id_limit_unit']) ? (int)$data['id_limit_unit'] : null;
        $this->i_remain_minute = isset($data['i_remain_minute']) ? (int)$data['i_remain_minute'] : null;
        $this->s_date = isset($data['s_date']) ? (string)$data['s_date'] : null;
    }
}
