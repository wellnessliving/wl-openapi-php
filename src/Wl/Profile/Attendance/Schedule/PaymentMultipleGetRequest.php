<?php

namespace WlSdk\Wl\Profile\Attendance\Schedule;

class PaymentMultipleGetRequest
{
    /**
     * List of appointment keys for which to load unpaid data.
     *
     * When specified, appointments are looked up directly by these keys, instead of by all unpaid
     * appointments booked for {@link \WlSdk\Wl\Profile\Attendance\Schedule\PaymentMultiple} on the day specified
     * in
     * {@link \WlSdk\Wl\Profile\Attendance\Schedule\PaymentMultiple}.
     *
     * @var string[]|null
     */
    public ?array $a_appointment = null;

    /**
     * Local date and time for which visit is booked in MySQL format.
     *
     * Can be `null` in case when {@link \WlSdk\Wl\Profile\Attendance\Schedule\PaymentMultiple} passed.
     *
     * @var string|null
     */
    public ?string $dtl_date = null;

    /**
     * `true` to also list the early-cancelled appointments, `false` to leave them out.
     *
     * An early-cancelled appointment is one whose visit has the status {@link \WlSdk\Wl\Visit\VisitSid} or
     * {@link \WlSdk\Wl\Visit\VisitSid}. It owes nothing: its `is_pay_need` and `has_unpaid_addon` are `false`, its
     * `a_addon` has no unpaid add-ons, and it has no purchase options. The flag works only together with
     * {@link \WlSdk\Wl\Profile\Attendance\Schedule\PaymentMultiple} set to `true`, and is ignored when it is
     * `false`. When
     * {@link \WlSdk\Wl\Profile\Attendance\Schedule\PaymentMultiple} is `true`, early-cancelled appointments are
     * not listed, since they owe
     * nothing.
     *
     * @var bool|null
     */
    public ?bool $is_cancel = null;

    /**
     * `true` to all appointments are related to the same user, `false` if appointments can be related to different
     * users.
     *
     * @var bool|null
     */
    public ?bool $is_relationship = true;

    /**
     * When set to `true` it's mean that need load full information about unpaid visits:
     * * List of available/existing POs.
     * * List of unpaid addons.
     * When set to `false` loaded only general information about visits on passed day.
     *
     * @var bool|null
     */
    public ?bool $is_simple = null;

    /**
     * `true` to get only unpaid appointments, `false` to get all appointments.
     *
     * @var bool|null
     */
    public ?bool $is_unpaid = true;

    /**
     * The business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The location key.
     *
     * Can be `null` in case when {@link \WlSdk\Wl\Profile\Attendance\Schedule\PaymentMultiple} passed.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * Last booked visit key.
     *
     * @var string|null
     */
    public ?string $k_visit = null;

    /**
     * The user's key.
     *
     * Can be empty when the payment is for one or more walk-in visits, in which case
     * {@link \WlSdk\Wl\Profile\Attendance\Schedule\PaymentMultiple} must be passed instead.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function params(): array
    {
        return array_filter(
            [
            'a_appointment' => $this->a_appointment,
            'dtl_date' => $this->dtl_date,
            'is_cancel' => $this->is_cancel,
            'is_relationship' => $this->is_relationship,
            'is_simple' => $this->is_simple,
            'is_unpaid' => $this->is_unpaid,
            'k_business' => $this->k_business,
            'k_location' => $this->k_location,
            'k_visit' => $this->k_visit,
            'uid' => $this->uid,
            ],
            static fn ($v) => $v !== null
        );
    }
}
