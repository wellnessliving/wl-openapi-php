<?php

namespace WlSdk\Wl\Appointment\Book\Purchase;

class Purchase72GetResponseLoginPromotionRestrictData
{
    /**
     * The count of future sessions that are paid with this Purchase Option.
     *
     * @var int|null
     */
    public ?int $i_book = null;

    /**
     * The limit of visits for the restriction period.
     *
     * @var int|null
     */
    public ?int $i_limit = null;

    /**
     * The number of remaining visits for the restriction period.
     *
     * @var int|null
     */
    public ?int $i_remain = null;

    /**
     * The usage count of the Purchase Option.
     *
     * @var int|null
     */
    public ?int $i_use = null;

    /**
     * The count of attended sessions before the last renewal.
     * This will be '0' if no sessions before the last renewal or if the Purchase Option doesn't auto-renew.
     *
     * @var int|null
     */
    public ?int $i_visit_past = null;

    /**
     * `true` if the restriction counts time.
     *
     * @var bool|null
     */
    public ?bool $is_limit_time = null;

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
     * The description of restriction period. For example, "this week" or "for a four-day period".
     *
     * @var string|null
     */
    public ?string $text_restriction = null;

    /**
     * The limit in hours and minutes, for example `6 h`. Empty if the restriction counts visits.
     *
     * @var string|null
     */
    public ?string $text_limit = null;

    /**
     * The remaining in hours and minutes, for example `2 h 25 min`. Empty if the restriction counts visits.
     *
     * @var string|null
     */
    public ?string $text_remain = null;

    /**
     * The same as `text_remain`, in words for screen readers, for example `2 hours 25 minutes`. Empty if the
     * restriction counts visits.
     *
     * @var string|null
     */
    public ?string $text_remain_aria = null;

    public function __construct(array $data)
    {
        $this->i_book = isset($data['i_book']) ? (int)$data['i_book'] : null;
        $this->i_limit = isset($data['i_limit']) ? (int)$data['i_limit'] : null;
        $this->i_remain = isset($data['i_remain']) ? (int)$data['i_remain'] : null;
        $this->i_use = isset($data['i_use']) ? (int)$data['i_use'] : null;
        $this->i_visit_past = isset($data['i_visit_past']) ? (int)$data['i_visit_past'] : null;
        $this->is_limit_time = isset($data['is_limit_time']) ? (bool)$data['is_limit_time'] : null;
        $this->id_limit_unit = isset($data['id_limit_unit']) ? (int)$data['id_limit_unit'] : null;
        $this->i_remain_minute = isset($data['i_remain_minute']) ? (int)$data['i_remain_minute'] : null;
        $this->text_restriction = isset($data['text_restriction']) ? (string)$data['text_restriction'] : null;
        $this->text_limit = isset($data['text_limit']) ? (string)$data['text_limit'] : null;
        $this->text_remain = isset($data['text_remain']) ? (string)$data['text_remain'] : null;
        $this->text_remain_aria = isset($data['text_remain_aria']) ? (string)$data['text_remain_aria'] : null;
    }
}
