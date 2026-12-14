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
     * The staff members who conduct the appointment together, in their order, the main one first.
     *
     *
     * For an appointment type with several staff members on one appointment. Every staff member of the list is
     * checked, and every one who is not free is a conflict of his own, which names him by `uid_staff` and
     * `text_staff`, so one date may have several conflicts. A holiday and the assets do not depend on the staff
     * member, and come once, in the conflict of the main staff member. If {@link
     * \WlSdk\Wl\Appointment\Book\Conflict\Conflict78} is given
     * too, it must be the first of the list.
     *
     * Every staff member of the list must provide the appointment type, otherwise the request is refused with the
     * error `staff-not-service`. A list of 2 or more staff members is refused with the error `staff-multiple-off`
     * while the business cannot book several staff members on one appointment yet.
     *
     * Not for an asset booking. Empty to search for {@link \WlSdk\Wl\Appointment\Book\Conflict\Conflict78} alone.
     *
     * @var string[]|null
     */
    public ?array $a_uid_staff_list = null;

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
     * A session of a recurring series to extend. Empty for a booking that does not extend a series.
     *
     * Given, the request checks the new sessions of the series as {@link
     * \WlSdk\Wl\Appointment\Book\Finish\FinishMultiple} books them
     * (key `k_appointment_extend` of a provider): `dt_date` is the first new session, `a_repeat` has only the new
     * end
     * of the series (`id_end` with `i_occurrence`, the new total of the sessions, or with `dl_end`, the new last
     * day),
     * and the pattern, the staff member and the time of the sessions are the ones of the series. The conflicts are
     * the ones of the new sessions alone. Requires exactly one client, who is the client of the series, a staff
     * member with access to the back office, no `k_appointment` and no `id_edit_range` other than
     * {@link \WlSdk\Wl\Appointment\Edit\EditRangeSid}.
     *
     * @var string|null
     */
    public ?string $k_appointment_extend = null;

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
            'a_uid_staff_list' => $this->a_uid_staff_list,
            'a_week' => $this->a_week,
            'dl_edit_from' => $this->dl_edit_from,
            'dl_edit_to' => $this->dl_edit_to,
            'dt_date' => $this->dt_date,
            'i_duration' => $this->i_duration,
            'id_edit_range' => $this->id_edit_range,
            'is_walk_in' => $this->is_walk_in,
            'json_service_addon' => $this->json_service_addon,
            'k_appointment' => $this->k_appointment,
            'k_appointment_extend' => $this->k_appointment_extend,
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
