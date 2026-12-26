<?php

namespace WlSdk\Wl\Appointment\Book\Conflict;

class Conflict78GetRequest
{
    /**
     * List of add-ons.
     *
     * @var string[]|null
     */
    public ?array $a_product = null;

    /**
     * Data of appointment repeat.
     * See key `a_repeat` of {@link \WlSdk\Wl\Appointment\Book\Finish\Finish} for details.
     *
     * `null` if repeat is not required. Empty array if the appointment is not recurring, otherwise:
     *
     * @var array|null
     */
    public ?array $a_repeat = null;

    /**
     * List of assets.
     *
     *
     * May be specified for service booking only.
     *
     * @var array[]|null
     */
    public ?array $a_resource = null;

    /**
     * List of user keys to book appointments.
     * There may be empty values in this list, which means that this is a walk-in.
     *
     * @var string[]|null
     */
    public ?array $a_uid = null;

    /**
     * New weekdays for a weekly forward reschedule, constants of {@link \WlSdk\ADateWeekSid}.
     * Empty to keep the current weekdays.
     *
     * @var int[]|null
     */
    public ?array $a_week = null;

    /**
     * First local date of the bounded reschedule range, in MySQL format.
     * Required for {@link \WlSdk\Wl\Appointment\Edit\EditRangeSid}; empty otherwise.
     *
     * @var string|null
     */
    public ?string $dl_edit_from = null;

    /**
     * Last local date of the bounded reschedule range, in MySQL format.
     * Required for {@link \WlSdk\Wl\Appointment\Edit\EditRangeSid}; empty otherwise.
     *
     * @var string|null
     */
    public ?string $dl_edit_to = null;

    /**
     * Date/time of appointment. In location timezone.
     *
     * @var string|null
     */
    public ?string $dt_date = null;

    /**
     * Appointment duration.
     * Must be specified for asset booking only.
     *
     * @var int|null
     */
    public ?int $i_duration = null;

    /**
     * Scope of a staff reschedule of a recurring appointment.
     *
     * Omitted or {@link \WlSdk\Wl\Appointment\Edit\EditRangeSid} keeps the existing single-session behavior.
     * A wider scope keeps each session's calendar date and checks its new time in the destination location.
     * Each returned `dt_date_global` is the key of that session's conflict solution on the write.
     *
     * @var int|null
     * @see \WlSdk\Wl\Appointment\Edit\EditRangeSid
     */
    public ?int $id_edit_range = null;

    /**
     * The mode type. One of the {@link \WlSdk\Wl\Mode\ModeSid} constants.
     *
     * Send the same mode as the booking gets. A mode of the backend needs the access to the backend of the
     * business
     * and allows a new recurring series that ends after a number of sessions to have up to 255 of them.
     *
     * `0` if the mode is not given. In this and in any other mode such a series has up to 104 sessions, also for a
     * staff member. The mode does not limit a series that ends on a date.
     *
     * @var int|null
     * @see \WlSdk\Wl\Mode\ModeSid
     */
    public ?int $id_mode = null;

    /**
     * If `true`, the client is a walk-in. Otherwise, this will be `false`.
     *
     * @var bool|null
     */
    public ?bool $is_walk_in = null;

    /**
     * Keys of the selected add-ons of the appointment, in JSON.
     *
     * For example `["12","34"]`. An empty string or an empty list if the appointment is booked without add-ons.
     * The
     * add-ons are services that are linked to the appointment as its add-ons. They run after the appointment, and
     * the
     * staff member of the appointment conducts them.
     *
     * @var string|null
     */
    public ?string $json_service_addon = null;

    /**
     * Appointment key. Empty for a new appointment.
     *
     * @var string|null
     */
    public ?string $k_appointment = null;

    /**
     * Location to show available appointment booking schedule.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * Asset key. Empty for service booking.
     *
     * @var string|null
     */
    public ?string $k_resource = null;

    /**
     * Service key. Empty for asset booking.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    /**
     * Staff member key.
     *
     * @var string|null
     */
    public ?string $k_staff = null;

    /**
     * The user key.
     *
     * This field is used if the client books for himself or for the relative.
     *
     * This field is incorrect to use for guest booking since in this case the client will be checked as a
     * relative.
     *
     * In case of a group booking or a guest booking, the key of the client who is making the booking is set here.
     *
     * @var string|null
     */
    public ?string $uid = null;

    /**
     * Staff member user key.
     *
     * @var string|null
     */
    public ?string $uid_staff = null;

    public function params(): array
    {
        return array_filter(
            [
            'a_product' => $this->a_product,
            'a_repeat' => $this->a_repeat,
            'a_resource' => $this->a_resource,
            'a_uid' => $this->a_uid,
            'a_week' => $this->a_week,
            'dl_edit_from' => $this->dl_edit_from,
            'dl_edit_to' => $this->dl_edit_to,
            'dt_date' => $this->dt_date,
            'i_duration' => $this->i_duration,
            'id_edit_range' => $this->id_edit_range,
            'id_mode' => $this->id_mode,
            'is_walk_in' => $this->is_walk_in,
            'json_service_addon' => $this->json_service_addon,
            'k_appointment' => $this->k_appointment,
            'k_location' => $this->k_location,
            'k_resource' => $this->k_resource,
            'k_service' => $this->k_service,
            'k_staff' => $this->k_staff,
            'uid' => $this->uid,
            'uid_staff' => $this->uid_staff,
            ],
            static fn ($v) => $v !== null
        );
    }
}
