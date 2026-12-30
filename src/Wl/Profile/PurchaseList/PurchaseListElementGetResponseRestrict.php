<?php

namespace WlSdk\Wl\Profile\PurchaseList;

class PurchaseListElementGetResponseRestrict
{
    /**
     * The number of sessions that may be booked during this period. Minutes when `id_limit_unit` counts time.
     *
     * @var int|null
     */
    public ?int $i_limit = null;

    /**
     * The number of sessions that remain available, never more than the sessions left on the purchase. Minutes
     * when `id_limit_unit` counts time, not compared with the sessions left.
     *
     * @var int|null
     */
    public ?int $i_remain = null;

    /**
     * The whole minutes left of a restriction counting time, `0` where more time was used than allowed. `null`
     * where the restriction counts visits.
     *
     * @var int|null
     */
    public ?int $i_remain_minute = null;

    /**
     * The unit of `i_limit` and `i_remain`, one of {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum}
     * constants: {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum}
     * where the restriction counts visits, {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} or {@link
     * \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} where it
     * counts time (the unit in which its limit is set; `i_limit` and `i_remain` are minutes in both).
     *
     * @var int|null
     * @see \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum
     */
    public ?int $id_limit_unit = null;

    /**
     * The name of the period type.
     *
     * @var string|null
     */
    public ?string $text_date = null;

    public function __construct(array $data)
    {
        $this->i_limit = isset($data['i_limit']) ? (int)$data['i_limit'] : null;
        $this->i_remain = isset($data['i_remain']) ? (int)$data['i_remain'] : null;
        $this->i_remain_minute = isset($data['i_remain_minute']) ? (int)$data['i_remain_minute'] : null;
        $this->id_limit_unit = isset($data['id_limit_unit']) ? (int)$data['id_limit_unit'] : null;
        $this->text_date = isset($data['text_date']) ? (string)$data['text_date'] : null;
    }
}
