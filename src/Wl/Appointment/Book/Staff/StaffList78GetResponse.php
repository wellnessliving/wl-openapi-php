<?php

namespace WlSdk\Wl\Appointment\Book\Staff;

/**
 * Response from GET
 */
class StaffList78GetResponse
{
    /**
     * A list of staff members with information about them.
     *
     * @var StaffList78GetResponseStaff[]|null
     */
    public ?array $a_staff = null;

    /**
     * Can staff booked unavailable staff.
     *
     * @var bool|null
     */
    public ?bool $can_book_unavailable_staff = null;

    /**
     * Determines whether to select the staff member's gender for the appointment.
     *
     * @var bool|null
     */
    public ?bool $has_gender = null;

    /**
     * Determines whether to select staff member(s) for the appointment.
     *
     * @var bool|null
     */
    public ?bool $has_staff = null;

    /**
     * The number of the staff members who conduct one appointment of the service together.
     *
     * `1` for an appointment of one staff member, and while the business cannot book several staff members on one
     * appointment yet. For 2 or more, the client picks a staff member for every place of the appointment, or
     * leaves a
     * place to any free staff member: the list {@link
     * \WlSdk\Wl\Appointment\Book\Staff\StaffList78GetResponse::$a_staff} gives the availability of every staff
     * member alone at {@link \WlSdk\Wl\Appointment\Book\Staff\StaffList78}, the same for every place, and the
     * picker of a place leaves out
     * the staff members already picked for the other places. The picked staff members are sent to the next steps
     * in
     * the order of the places, as `a_uid_staff_list` of
     * {@link \WlSdk\Wl\Appointment\Book\Schedule\DayTime79} and of the finish.
     *
     * @var int|null
     */
    public ?int $i_staff_appointment = null;

    /**
     * Determines if the staff list has male and female members.
     *
     * @var bool|null
     */
    public ?bool $is_gender_different = null;

    public function __construct(array $data)
    {
        $this->a_staff = isset($data['a_staff']) ? array_map(static fn ($item) => new StaffList78GetResponseStaff((array)$item), (array)$data['a_staff']) : null;
        $this->can_book_unavailable_staff = isset($data['can_book_unavailable_staff']) ? (bool)$data['can_book_unavailable_staff'] : null;
        $this->has_gender = isset($data['has_gender']) ? (bool)$data['has_gender'] : null;
        $this->has_staff = isset($data['has_staff']) ? (bool)$data['has_staff'] : null;
        $this->i_staff_appointment = isset($data['i_staff_appointment']) ? (int)$data['i_staff_appointment'] : null;
        $this->is_gender_different = isset($data['is_gender_different']) ? (bool)$data['is_gender_different'] : null;
    }
}
