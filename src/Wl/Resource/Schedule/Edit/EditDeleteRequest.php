<?php

namespace WlSdk\Wl\Resource\Schedule\Edit;

class EditDeleteRequest
{
    /**
     * Last date of the range of dates to which the change applies, in MySQL format.
     *
     * The part of the period after this date stays as it is.
     * Must be sent together with {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit}. Empty to apply the change to the
     * whole period.
     *
     * @var string|null
     */
    public ?string $dt_range_end = null;

    /**
     * First date of the range of dates to which the change applies, in MySQL format.
     *
     * The part of the period before this date stays as it is.
     * Must be sent together with {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit}. Empty to apply the change to the
     * whole period.
     *
     * @var string|null
     */
    public ?string $dt_range_start = null;

    /**
     * Whether the bookings that the change cancels may be cancelled.
     *
     * `true` to save the change and cancel the bookings.
     * `false` to save nothing if the change cancels bookings, and to return them in {@link
     * \WlSdk\Wl\Resource\Schedule\Edit\EditPutResponse::$a_booking}.
     *
     * @var bool|null
     */
    public ?bool $is_confirm = null;

    /**
     * Whether the clients whose bookings the change cancels or changes are informed by email.
     *
     * `true` to send an email, `false` not to send it.
     *
     * @var bool|null
     */
    public ?bool $is_inform_mail = null;

    /**
     * Whether the clients whose bookings the change cancels or changes are informed by SMS.
     *
     * `true` to send an SMS, `false` not to send it.
     *
     * @var bool|null
     */
    public ?bool $is_inform_sms = null;

    /**
     * Key of the business of the asset.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the period to edit or delete.
     *
     * @var string|null
     */
    public ?string $k_resource_period = null;

    public function params(): array
    {
        return array_filter(
            [
            'dt_range_end' => $this->dt_range_end,
            'dt_range_start' => $this->dt_range_start,
            'is_confirm' => $this->is_confirm,
            'is_inform_mail' => $this->is_inform_mail,
            'is_inform_sms' => $this->is_inform_sms,
            'k_business' => $this->k_business,
            'k_resource_period' => $this->k_resource_period,
            ],
            static fn ($v) => $v !== null
        );
    }
}
