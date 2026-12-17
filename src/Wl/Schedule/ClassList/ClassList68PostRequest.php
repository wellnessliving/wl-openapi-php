<?php

namespace WlSdk\Wl\Schedule\ClassList;

class ClassList68PostRequest
{
    /**
     * The list of classes keys to filter.
     * Return sessions with matching class IDs.
     *
     * If it's empty and {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} is `true`, all classes will be returned.
     *
     * @var string[]|null
     */
    public ?array $a_class = null;

    /**
     * List of tabs keys.
     *
     * This will be ignored if {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} is `true`.
     *
     * If list of tab keys is not empty, {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} is mandatory.
     *
     * `null` if no filtering by Book Now Tab is required.
     *
     * @var string[]|null
     */
    public ?array $a_class_tab = null;

    /**
     * Class filter by day of the week.
     * Array of number representing the days of the week.
     * Return sessions matching the given weekdays.
     * (7 = Sunday, 1 = Monday, ..., 6 = Saturday)
     *
     * Empty array means no filtering.
     *
     * @var int[]|null
     */
    public ?array $a_day = null;

    /**
     * The list of event keys to filter.
     * Return sessions with matching event keys.
     *
     * If it's empty and {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} is `true`, all events will be returned.
     *
     * @var string[]|null
     */
    public ?array $a_event = null;

    /**
     * The list of location keys to filter results.
     * If it's empty, schedule for all locations will be returned.
     * All given locations should be from the same business, which is sent in {@link
     * \WlSdk\Wl\Schedule\ClassList\ClassList}.
     *
     * @var string[]|null
     */
    public ?array $a_location = null;

    /**
     * Class filter by time of day.
     * List of arrays with start and end time in "HH:MM" format (24h).
     * Include sessions that start between the specified time range.
     *
     * Each value is array with time parameters:
     *
     *
     * Empty array means no filtering.
     *
     * @var array[]|null
     */
    public ?array $a_time = null;

    /**
     * The list start date in MySQL format.
     *
     * May be empty when {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} is not empty: then the day before the
     * earliest start date of
     * these events is used, or today if none of them has a start date.
     * Otherwise, it is required.
     *
     * If {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} is `true`, the dates of an event are the dates of all
     * its sessions that
     * are not removed, the canceled ones included. Otherwise, they are the dates of its sessions that are not
     * canceled.
     *
     * @var string|null
     */
    public ?string $dt_date = null;

    /**
     * The list end date in MySQL format.
     *
     * If left empty and {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} is not empty, the day after the latest
     * end date of these
     * events is used.
     * If {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} is `true`, the dates of an event are the dates of all
     * its sessions that
     * are not removed, the canceled ones included. Otherwise, they are the dates of its sessions that are not
     * canceled.
     *
     * @var string|null
     */
    public ?string $dt_end = null;

    /**
     * If `true`, the sessions that have ended are not returned in {@link
     * \WlSdk\Wl\Schedule\ClassList\ClassList68PostResponse::$a_session} and are not
     * counted in {@link \WlSdk\Wl\Schedule\ClassList\ClassList68PostResponse::$a_quick}, while {@link
     * \WlSdk\Wl\Schedule\ClassList\ClassList68PostResponse::$a_calendar} still lists their days.
     * A session has ended when its end, the start `dt_date` in UTC plus `i_duration` minutes, is before the
     * current
     * time. A session that has started and has not ended yet is returned.
     * This holds for the canceled sessions of {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} as well.
     *
     * If `false`, the sessions that have ended are returned and counted as all the other sessions.
     *
     * @var bool|null
     */
    public ?bool $hide_past = null;

    /**
     * ID of tab. One of {@link \WlSdk\Wl\Classes\Tab\TabSid} constants.
     * This will be ignored if {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} is `true`.
     *
     * `null` if no filtering by tab is required.
     *
     * @var int|null
     * @see \WlSdk\Wl\Classes\Tab\TabSid
     */
    public ?int $id_class_tab = null;

    /**
     * `true` means to not generate {@link \WlSdk\Wl\Schedule\ClassList\ClassList68PostResponse::$a_session}
     * result.
     * Can be used, if you do not need full information about existing classes and result in {@link
     * \WlSdk\Wl\Schedule\ClassList\ClassList68PostResponse::$a_calendar} is enough.
     *
     * @var bool|null
     */
    public ?bool $is_response_short = null;

    /**
     * If `true`, sessions from every class tab are returned. If `false`, use the
     * {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} or {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} to
     * filter sessions by class tab.
     *
     * @var bool|null
     */
    public ?bool $is_tab_all = null;

    /**
     * Class filter by type.
     * The class is virtual.
     *
     * `true`: Only virtual classes.
     * `false`: Only in-person.
     * `null` or not set: No filtering.
     *
     * @var bool|null
     */
    public ?bool $is_virtual = null;

    /**
     * The business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The tab key.
     * This will be ignored if {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} is `true`.
     *
     * @var string|null
     */
    public ?string $k_class_tab = null;

    /**
     * Key of timezone.
     *
     * If not set then use default client timezone.
     *
     * @var string|null
     */
    public ?string $k_timezone = null;

    /**
     * The list of staff members to filter.
     * A comma separated list of staff keys.
     *
     * @var string|null
     */
    public ?string $s_staff = null;

    /**
     * The list of staff user keys to filter.
     * A comma separated list of staff user keys.
     *
     * @var string|null
     */
    public ?string $s_staff_uid = null;

    /**
     * Whether to compute and add the per-session booking status fields to each element of
     * {@link \WlSdk\Wl\Schedule\ClassList\ClassList68PostResponse::$a_session}: `can_book`, `is_book`,
     * `is_wait_list`,
     * `id_deny_reason`.
     *
     *  It requires evaluating the full
     * booking policy (promotions, family accounts, resource availability, etc.) for every returned session, which
     * is significantly more expensive than the rest of this API. Defaults to `false` so that regular schedule
     * listing calls are not slowed down; enable it only when the caller actually needs these fields.
     *
     * @var bool|null
     */
    public ?bool $show_book_status = null;

    /**
     * If `true`, canceled sessions will be returned. If `false`, canceled sessions won't be returned.
     *
     * Only the canceled sessions that are shown on the schedule are returned, unless
     * {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} is `true`.
     *
     * @var bool|null
     */
    public ?bool $show_cancel = null;

    /**
     * If `true` together with {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} and a non-empty {@link
     * \WlSdk\Wl\Schedule\ClassList\ClassList68},
     * canceled sessions are returned whether they are shown on the schedule or not: also the sessions canceled
     * with
     * the option "Display as canceled on schedule" turned off.
     * If {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} is empty, or {@link
     * \WlSdk\Wl\Schedule\ClassList\ClassList68} is `false`, this flag has
     * no effect on the list.
     *
     * If `true`, the current user must be signed in and have access to the backend of the business of
     * {@link \WlSdk\Wl\Schedule\ClassList\ClassList68}, otherwise the request fails with the error
     * `access-backend`.
     *
     * If `false`, the canceled sessions are returned as {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} says.
     *
     * @var bool|null
     */
    public ?bool $show_cancel_all = null;

    /**
     * If `true`, classes will be included in the response. `false` - otherwise.
     *
     * @var bool|null
     */
    public ?bool $show_class = true;

    /**
     * If `true`, events are also returned. If `false`, only classes are returned.
     *
     * @var bool|null
     */
    public ?bool $show_event = null;

    /**
     * Whether to generate {@link \WlSdk\Wl\Schedule\ClassList\ClassList68PostResponse::$a_quick} a quick filter.
     * If `true`, a quick filter will be generated. `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $show_quick_filter = null;

    /**
     * If `true`, ticketed events are also returned, even if {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} is
     * `false`.
     * If `false`, ticketed events are returned only as a part of all events, see {@link
     * \WlSdk\Wl\Schedule\ClassList\ClassList68}.
     *
     * To get only ticketed events, set {@link \WlSdk\Wl\Schedule\ClassList\ClassList68} and {@link
     * \WlSdk\Wl\Schedule\ClassList\ClassList68}
     * to `false`, and this flag to `true`.
     *
     * @var bool|null
     */
    public ?bool $show_ticket = null;

    /**
     * The user key.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function params(): array
    {
        return array_filter(
            [
            'a_class' => $this->a_class,
            'a_class_tab' => $this->a_class_tab,
            'a_day' => $this->a_day,
            'a_event' => $this->a_event,
            'a_location' => $this->a_location,
            'a_time' => $this->a_time,
            'dt_date' => $this->dt_date,
            'dt_end' => $this->dt_end,
            'hide_past' => $this->hide_past,
            'id_class_tab' => $this->id_class_tab,
            'is_response_short' => $this->is_response_short,
            'is_tab_all' => $this->is_tab_all,
            'is_virtual' => $this->is_virtual,
            'k_business' => $this->k_business,
            'k_class_tab' => $this->k_class_tab,
            'k_timezone' => $this->k_timezone,
            's_staff' => $this->s_staff,
            's_staff_uid' => $this->s_staff_uid,
            'show_book_status' => $this->show_book_status,
            'show_cancel' => $this->show_cancel,
            'show_cancel_all' => $this->show_cancel_all,
            'show_class' => $this->show_class,
            'show_event' => $this->show_event,
            'show_quick_filter' => $this->show_quick_filter,
            'show_ticket' => $this->show_ticket,
            'uid' => $this->uid,
            ],
            static fn ($v) => $v !== null
        );
    }
}
