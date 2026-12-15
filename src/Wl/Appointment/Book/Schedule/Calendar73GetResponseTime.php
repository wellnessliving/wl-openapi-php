<?php

namespace WlSdk\Wl\Appointment\Book\Schedule;

class Calendar73GetResponseTime
{
    /**
     * Date of the calendar.
     *
     * @var string|null
     */
    public ?string $dt_date = null;

    /**
     * Same moment as `dt_date`, converted to real UTC date and time, in MySQL format.
     *
     * @var string|null
     */
    public ?string $dtu_date = null;

    /**
     * The count of clients that have already booked this appointment.
     *
     * @var int|null
     */
    public ?int $i_count = null;

    /**
     * Integer representation of appointment schedule time.
     *
     * @var int|null
     */
    public ?int $i_time = null;

    /**
     * The count of clients on the waiting list for this appointment.
     *
     * @var int|null
     */
    public ?int $i_wait = null;

    /**
     * Whether the appointment can be booked only in a wait list.
     *
     * @var bool|null
     */
    public ?bool $is_waitlist = null;

    /**
     * **DEPRECATED** If this time is already occupied by any client and staff member
     * (but service capacity is not exhausted), this key contains key of staff member.
     *  Otherwise - `0`.
     *
     * @var string|null
     */
    public ?string $k_staff = null;

    /**
     * If this time is already occupied by any client and staff member (but service capacity is not exhausted),
     *   this key contains user key of staff member.  Otherwise - `0`.
     *
     * @var string|null
     */
    public ?string $uid_staff = null;

    /**
     * String representation of appointment schedule time.
     *
     * @var string|null
     */
    public ?string $s_title = null;

    /**
     * User key of the staff member the system would assign for this time if the client booked with any staff
     * member.
     * Populated only when no specific staff member is requested and the booking is not back-to-back.
     * When {@link \WlSdk\Wl\Appointment\Book\Schedule\DayTime} is set, this is a staff member from that list.
     * A staff member who is free at this time is suggested before one who can take the client only into a wait
     * list; the latter is suggested only when no staff member is free at this time.
     *
     * `'0'` when not applicable or for asset bookings, and for an appointment type with several staff members
     * on one appointment, which one staff member does not describe.
     *
     * @var string|null
     */
    public ?string $uid_staff_suggest = null;

    public function __construct(array $data)
    {
        $this->dt_date = isset($data['dt_date']) ? (string)$data['dt_date'] : null;
        $this->dtu_date = isset($data['dtu_date']) ? (string)$data['dtu_date'] : null;
        $this->i_count = isset($data['i_count']) ? (int)$data['i_count'] : null;
        $this->i_time = isset($data['i_time']) ? (int)$data['i_time'] : null;
        $this->i_wait = isset($data['i_wait']) ? (int)$data['i_wait'] : null;
        $this->is_waitlist = isset($data['is_waitlist']) ? (bool)$data['is_waitlist'] : null;
        $this->k_staff = isset($data['k_staff']) ? (string)$data['k_staff'] : null;
        $this->uid_staff = isset($data['uid_staff']) ? (string)$data['uid_staff'] : null;
        $this->s_title = isset($data['s_title']) ? (string)$data['s_title'] : null;
        $this->uid_staff_suggest = isset($data['uid_staff_suggest']) ? (string)$data['uid_staff_suggest'] : null;
    }
}
