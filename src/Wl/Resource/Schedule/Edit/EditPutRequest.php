<?php

namespace WlSdk\Wl\Resource\Schedule\Edit;

class EditPutRequest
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

    /**
     * New last date of the period, in MySQL format.
     *
     * Ignored if {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit} is `true`.
     * `null` to keep the last date as it is. An empty string is refused: send {@link
     * \WlSdk\Wl\Resource\Schedule\Edit\Edit} as `true`
     * to remove the last date.
     *
     * @var string|null
     */
    public ?string $dt_end_date = null;

    /**
     * New end time of the period, in MySQL format.
     *
     * `null` to keep the end time as it is.
     *
     * @var string|null
     */
    public ?string $dt_end_time = null;

    /**
     * New first date of the period, in MySQL format.
     *
     * `null` to keep the first date as it is.
     *
     * @var string|null
     */
    public ?string $dt_start_date = null;

    /**
     * New start time of the period, in MySQL format.
     *
     * `null` to keep the start time as it is.
     *
     * @var string|null
     */
    public ?string $dt_start_time = null;

    /**
     * Whether the period has no end date.
     *
     * `true` to remove the end date of the period.
     * `false` to give the period an end date: {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit}, or the current end
     * date of the period.
     * `null` to keep the end date as it is, or to set {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit} if it is sent.
     *
     * @var bool|null
     */
    public ?bool $is_eternal = null;

    /**
     * Whether the bookings that the change impacts are cancelled.
     *
     * `true` to cancel the bookings, see also {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit}.
     * `false` to keep the bookings as they are.
     *
     * @var bool|null
     */
    public ?bool $is_remove = null;

    /**
     * Key of the asset to which the period is moved.
     *
     * The asset must be active, belong to the business {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit} and to the
     * location of the
     * period. `null` to keep the asset as it is.
     *
     * @var string|null
     */
    public ?string $k_resource = null;

    /**
     * New note of the period.
     *
     * `null` to keep the note as it is. An empty string removes the note.
     *
     * @var string|null
     */
    public ?string $text_note = null;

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
            'dt_end_date' => $this->dt_end_date,
            'dt_end_time' => $this->dt_end_time,
            'dt_start_date' => $this->dt_start_date,
            'dt_start_time' => $this->dt_start_time,
            'is_eternal' => $this->is_eternal,
            'is_remove' => $this->is_remove,
            'k_resource' => $this->k_resource,
            'text_note' => $this->text_note,
            ],
            static fn ($v) => $v !== null
        );
    }
}
