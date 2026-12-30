<?php

namespace WlSdk\Wl\Profile\PurchaseList;

class PurchaseListElementGetResponseRestrictLog
{
    /**
     * The periods of the visit limit. Every element has the following keys:
     *
     * @var PurchaseListElementGetResponseRestrictLogList|null
     */
    public ?PurchaseListElementGetResponseRestrictLogList $a_list = null;

    /**
     * The number of visits that the client can use in a period. Minutes where `id_limit_unit` counts time.
     *
     * @var int|null
     */
    public ?int $i_limit = null;

    /**
     * The length of a period in the units of `id_duration`: "every n" units.
     *
     * @var int|null
     */
    public ?int $i_period = null;

    /**
     * How the periods are calculated: by the calendar, or by the payment cycles of the membership.
     * One of {@link \WlSdk\Wl\Login\Promotion\Attendance\RestrictionCalculateSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Login\Promotion\Attendance\RestrictionCalculateSid
     */
    public ?int $id_calculate = null;

    /**
     * The unit of a period. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_duration = null;

    /**
     * The unit of the visit limit (WL-97026), one of {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum}
     * constants: {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum}
     * where it counts visits, {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} or {@link
     * \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} where it counts time
     * (the unit in which the limit is set); the numbers of the limit and of its periods are minutes in both.
     *
     * @var int|null
     * @see \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum
     */
    public ?int $id_limit_unit = null;

    /**
     * `true` if unpaid visits are paid off when the visit limit resets. `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_reconcile_visit = null;

    /**
     * `true` if rolled-over visits expire. `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_roll_over_expire = null;

    /**
     * `true` if the client can use rolled-over visits during a hold. `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_roll_over_hold = null;

    /**
     * `true` if the visits can be used after the purchase option expires. `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_visit_conversion = null;

    /**
     * The title of `id_calculate`.
     *
     * @var string|null
     */
    public ?string $text_calculate = null;

    /**
     * The title of `id_duration`.
     *
     * @var string|null
     */
    public ?string $text_duration = null;

    public function __construct(array $data)
    {
        $this->a_list = isset($data['a_list']) ? new PurchaseListElementGetResponseRestrictLogList((array)$data['a_list']) : null;
        $this->i_limit = isset($data['i_limit']) ? (int)$data['i_limit'] : null;
        $this->i_period = isset($data['i_period']) ? (int)$data['i_period'] : null;
        $this->id_calculate = isset($data['id_calculate']) ? (int)$data['id_calculate'] : null;
        $this->id_duration = isset($data['id_duration']) ? (int)$data['id_duration'] : null;
        $this->id_limit_unit = isset($data['id_limit_unit']) ? (int)$data['id_limit_unit'] : null;
        $this->is_reconcile_visit = isset($data['is_reconcile_visit']) ? (bool)$data['is_reconcile_visit'] : null;
        $this->is_roll_over_expire = isset($data['is_roll_over_expire']) ? (bool)$data['is_roll_over_expire'] : null;
        $this->is_roll_over_hold = isset($data['is_roll_over_hold']) ? (bool)$data['is_roll_over_hold'] : null;
        $this->is_visit_conversion = isset($data['is_visit_conversion']) ? (bool)$data['is_visit_conversion'] : null;
        $this->text_calculate = isset($data['text_calculate']) ? (string)$data['text_calculate'] : null;
        $this->text_duration = isset($data['text_duration']) ? (string)$data['text_duration'] : null;
    }
}
