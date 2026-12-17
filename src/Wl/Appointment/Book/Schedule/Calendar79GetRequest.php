<?php

namespace WlSdk\Wl\Appointment\Book\Schedule;

class Calendar79GetRequest
{
    /**
     * Keys of the assets to mark the days of. Empty for no list.
     * When it is set, a day is marked as available when at least one listed asset is free on it, without naming
     * the
     * asset. Only the listed assets that are active assets of the location and that clients can book count: the
     * other
     * assets of the location are ignored, and so are the listed keys that are not such assets. A key that is not a
     * valid key is refused. It works whatever the business setting "Allow clients to select a date and time, then
     * the
     * available asset" and the role of the user are.
     * With {@link \WlSdk\Wl\Appointment\Book\Schedule\Calendar78}, only the listed assets that offer that duration
     * count. Without it, the
     * first duration of each asset is used.
     *
     * It cannot be combined with {@link \WlSdk\Wl\Appointment\Book\Schedule\Calendar78}, {@link
     * \WlSdk\Wl\Appointment\Book\Schedule\Calendar78},
     * {@link \WlSdk\Wl\Appointment\Book\Schedule\Calendar78} or {@link
     * \WlSdk\Wl\Appointment\Book\Schedule\Calendar78}.
     * It does not need {@link \WlSdk\Wl\Appointment\Book\Schedule\Calendar78} or {@link
     * \WlSdk\Wl\Appointment\Book\Schedule\Calendar78}. When
     * they are sent too, only the list limits the assets.
     *
     * @var string[]|null
     */
    public ?array $a_resource = null;

    /**
     * The list of staff members to limit the availability to. Empty means no limit.
     * Each element is the user key of a staff member.
     *
     * When the list is set, only the times that a listed staff member can take are returned, and the suggested
     * staff
     * member of each time is taken from this list.
     * The list is ignored when {@link \WlSdk\Wl\Appointment\Book\Schedule\DayTime} (or the legacy {@link
     * \WlSdk\Wl\Appointment\Book\Schedule\DayTime}) is set,
     * and for asset bookings.
     * Listed staff members who cannot take the booking (not configured for the service, without a work period at
     * the
     * location, inactive) are skipped. When none of the listed staff members remains, no availability is returned.
     *
     * @var string[]|null
     */
    public ?array $a_staff = null;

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
     * For an appointment type with several staff members on one appointment. A day is available only when it has a
     * time
     * at which every staff member of the list is free for the whole appointment, and the other places of the
     * appointment can be taken by other free staff members of the appointment type. If
     * {@link \WlSdk\Wl\Appointment\Book\Schedule\Calendar79} is given too, it must be the first of the list.
     *
     * Every staff member of the list must provide the appointment type, otherwise the request is refused with the
     * error
     * `staff-not-service`. A list of 2 or more staff members is refused with the error `staff-multiple-off` while
     * the
     * business cannot book several staff members on one appointment yet.
     *
     * The list may not be longer than the number of the staff members of one appointment of the type, also for a
     * staff
     * member who books ({@link \WlSdk\Wl\Appointment\Book\Schedule\Calendar79}): the search finds exactly that
     * number. The finish and the
     * conflicts of a booking by a staff member take a longer list, up to 6 staff members.
     *
     * Not for an asset booking, a back-to-back booking, a service bundle, and not together with
     * {@link \WlSdk\Wl\Appointment\Book\Schedule\Calendar79}. Empty to search by {@link
     * \WlSdk\Wl\Appointment\Book\Schedule\Calendar79}.
     *
     * @var string[]|null
     */
    public ?array $a_uid_staff_list = null;

    /**
     * The date to show the available appointment booking schedule.
     *
     * @var string|null
     */
    public ?string $dt_date = null;

    /**
     * The duration of the asset booking or custom appointment duration in minutes. Zero in case of service
     * predefined duration.
     * In case of back-to-back booking - custom duration of first appointment.
     *
     * @var int|null
     */
    public ?int $i_duration = null;

    /**
     * An index of the selected asset. `0` for booking of service or if asset is not on layout.
     *
     * @var int|null
     */
    public ?int $i_index = null;

    /**
     * The ID of the staff member's gender.
     * In case of back-to-back booking - staff gender of first appointment.
     * One of the {@link \WlSdk\AGenderSid} constants. `0` means no limitations on staff gender.
     *
     * @var int|null
     * @see \WlSdk\AGenderSid
     */
    public ?int $id_gender_staff = null;

    /**
     * Determines whether multiple appointments are booked in back-to-back mode.
     *
     * @var bool|null
     */
    public ?bool $is_back_to_back = null;

    /**
     * If calendar should be displayed in month view mode.
     *
     * @var bool|null
     */
    public ?bool $is_month_view = true;

    /**
     * `true` to mark a day as available when at least one asset of the location that clients can book is free on
     * it,
     * without naming the asset. It works whatever the business setting "Allow clients to select a date and time,
     * then
     * the available asset" is.
     * `false` to mark the days of the service or of the asset of the request.
     *
     * It cannot be combined with {@link \WlSdk\Wl\Appointment\Book\Schedule\Calendar78}, {@link
     * \WlSdk\Wl\Appointment\Book\Schedule\Calendar78},
     * {@link \WlSdk\Wl\Appointment\Book\Schedule\Calendar78} or {@link
     * \WlSdk\Wl\Appointment\Book\Schedule\Calendar78}.
     * With {@link \WlSdk\Wl\Appointment\Book\Schedule\Calendar78}, only the assets that offer that duration count.
     * Without it, the first
     * duration of each asset is used.
     * {@link \WlSdk\Wl\Appointment\Book\Schedule\Calendar78} marks the days of the listed assets alone, also
     * without this option.
     *
     * @var bool|null
     */
    public ?bool $is_resource_any = null;

    /**
     * `true` if the services of {@link \WlSdk\Wl\Appointment\Book\Schedule\DayTime} are booked at one time, as the
     * services of a
     * service bundle of {@link \WlSdk\Wl\Service\Bundle\BundleScheduleEnum} are: a time is offered only when
     * every service of the list is free at it.
     *
     * `false` if they are booked one after another: every next service starts when the previous one ends, plus its
     * padding and the gap `i_gap` of {@link \WlSdk\Wl\Appointment\Book\Schedule\DayTime}.
     *
     * Set together with {@link \WlSdk\Wl\Appointment\Book\Schedule\DayTime}, which says that the list is booked as
     * one request at
     * all.
     *
     * @var bool|null
     */
    public ?bool $is_same_time = null;

    /**
     * `true` if the request is made by staff member; in this case booking policy restrictions are ignored.
     * `false` if the request is made by client; booking policy restrictions are applied.
     *
     * @var bool|null
     */
    public ?bool $is_staff = null;

    /**
     * `true` if one staff member provides every service of {@link \WlSdk\Wl\Appointment\Book\Schedule\DayTime}, as
     * the setting
     * {@link \WlSdk\Wl\Service\Bundle\BundleStaffEnum} of a service bundle asks: a time is offered only when one
     * staff member who provides every service of the bundle is free for all of them. `false` if every service
     * takes a
     * staff member of its own.
     *
     * Set together with {@link \WlSdk\Wl\Appointment\Book\Schedule\DayTime}, which says that the list is booked as
     * one request at
     * all.
     *
     * @var bool|null
     */
    public ?bool $is_staff_same = null;

    /**
     * `true` - search in all tabs.
     * `false` - search only for the selected bookable tab.
     *
     * Cannot be set simultaneously with {DayTimeApi::$k_class_tab}.
     *
     * @var bool|null
     */
    public ?bool $is_tab_all = null;

    /**
     * `true` - return service categories that have no staff members able to conduct them.
     * `false` - return only service categories that have staff members able to conduct them.
     *
     * @var bool|null
     */
    public ?bool $is_unavailable = null;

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
     * staff member of the appointment conducts them. They are available only for the booking of an appointment,
     * not of
     * an asset, and not for the back-to-back booking.
     *
     * @var string|null
     */
    public ?string $json_service_addon = null;

    /**
     * Current booking tab.
     * Only used for asset booking with "Allow clients to select a date and time, then the available asset" booking
     * policy enabled.
     *
     * Cannot be set simultaneously with {DayTimeApi::$is_tab_all}.
     *
     * @var string|null
     */
    public ?string $k_class_tab = null;

    /**
     * Location to show available appointment booking schedule.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * The resource key to show which days are available for booking.
     * Should be `0` in case of back-to-back booking.
     *
     * @var string|null
     */
    public ?string $k_resource = null;

    /**
     * Key of the asset category that limits {@link \WlSdk\Wl\Appointment\Book\Schedule\Calendar78} to the assets
     * of that category.
     * `'0'` for the assets of all the categories.
     * It may be set only together with {@link \WlSdk\Wl\Appointment\Book\Schedule\Calendar78} or {@link
     * \WlSdk\Wl\Appointment\Book\Schedule\Calendar78}.
     * When {@link \WlSdk\Wl\Appointment\Book\Schedule\Calendar78} is set, the category is still checked, but only
     * the list limits the
     * assets.
     *
     * @var string|null
     */
    public ?string $k_resource_category = null;

    /**
     * The service key used for showing the available appointment booking schedule.
     * In case of back-to-back booking - service key of first appointment.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    /**
     * The service bundle whose services are booked by this request. Primary key of the service bundle. An empty
     * string for a booking that is not a bundle.
     *
     * It marks the request as a booking of a bundle, which the booking window follows: the window of a bundle is
     * one
     * for every service of it, the strictest of the windows of its services, and not the window of each service
     * measured from its own start.
     *
     * Set together with {@link \WlSdk\Wl\Appointment\Book\Schedule\DayTime}, which says that the services are
     * booked as one request
     * at all.
     *
     * @var string|null
     */
    public ?string $k_service_bundle = null;

    /**
     * Key of timezone.
     *
     * `null` if not set to use client's profile timezone.
     *
     * @var string|null
     */
    public ?string $k_timezone = null;

    /**
     * The staff key to show what days are available for booking.
     *
     * For back-to-back booking ({@link \WlSdk\Wl\Appointment\Book\Schedule\DayTime} == `true`): array of
     * appointments for back-to-back booking.
     * Converted to JSON string to be usable as model key. Each item is an array with next structure:
     *
     * @var string|null
     */
    public ?string $s_appointment = null;

    /**
     * A list of service add-ons keys(encoded as JSON string).
     * In case of back-to-back booking - add-ons of first appointment.
     *
     * @var string|null
     */
    public ?string $s_product = null;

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
     * The staff user key used for showing the available appointment booking schedule.
     * In case of back-to-back booking - staff user key of first appointment.
     * `0` means any available staff.
     *
     * @var string|null
     */
    public ?string $uid_staff = null;

    public function params(): array
    {
        return array_filter(
            [
            'a_resource' => $this->a_resource,
            'a_staff' => $this->a_staff,
            'a_uid' => $this->a_uid,
            'a_uid_staff_list' => $this->a_uid_staff_list,
            'dt_date' => $this->dt_date,
            'i_duration' => $this->i_duration,
            'i_index' => $this->i_index,
            'id_gender_staff' => $this->id_gender_staff,
            'is_back_to_back' => $this->is_back_to_back,
            'is_month_view' => $this->is_month_view,
            'is_resource_any' => $this->is_resource_any,
            'is_same_time' => $this->is_same_time,
            'is_staff' => $this->is_staff,
            'is_staff_same' => $this->is_staff_same,
            'is_tab_all' => $this->is_tab_all,
            'is_unavailable' => $this->is_unavailable,
            'is_walk_in' => $this->is_walk_in,
            'json_service_addon' => $this->json_service_addon,
            'k_class_tab' => $this->k_class_tab,
            'k_location' => $this->k_location,
            'k_resource' => $this->k_resource,
            'k_resource_category' => $this->k_resource_category,
            'k_service' => $this->k_service,
            'k_service_bundle' => $this->k_service_bundle,
            'k_timezone' => $this->k_timezone,
            's_appointment' => $this->s_appointment,
            's_product' => $this->s_product,
            'uid' => $this->uid,
            'uid_staff' => $this->uid_staff,
            ],
            static fn ($v) => $v !== null
        );
    }
}
