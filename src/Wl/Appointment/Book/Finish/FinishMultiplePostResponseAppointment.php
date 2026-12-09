<?php

namespace WlSdk\Wl\Appointment\Book\Finish;

class FinishMultiplePostResponseAppointment
{
    /**
     * The staff members who conduct the appointment, in their order, the main one first. Every element is the
     * user key of a staff member.
     * One element for an appointment of one staff member, the same as its `uid_staff`. Empty for an asset booking.
     *
     * @var string[]|null
     */
    public ?array $a_uid_staff_list = null;

    /**
     * The date and time of the visit of the appointment, in MySQL format in UTC.
     *
     * @var string|null
     */
    public ?string $dt_date = null;

    /**
     * `true` if the visit of the client is on the wait list of the appointment ({@link \WlSdk\Wl\Visit\VisitSid}),
     * `false`
     * otherwise. Also `false` for a visit that is removed before the answer is made.
     *
     * @var bool|null
     */
    public ?bool $is_wait = null;

    /**
     * The appointment key.
     *
     * @var string|null
     */
    public ?string $k_appointment = null;

    /**
     * The recurring series of the appointment.
     * `null` if the appointment is not booked recurringly.
     *
     * @var string|null
     */
    public ?string $k_appointment_repeat = null;

    /**
     * The location of the appointment.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * The appointment type, or `null` for an asset booking.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    /**
     * The visit of the client.
     *
     * @var string|null
     */
    public ?string $k_visit = null;

    /**
     * The client of the visit.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function __construct(array $data)
    {
        $this->a_uid_staff_list = isset($data['a_uid_staff_list']) ? (array)$data['a_uid_staff_list'] : null;
        $this->dt_date = isset($data['dt_date']) ? (string)$data['dt_date'] : null;
        $this->is_wait = isset($data['is_wait']) ? (bool)$data['is_wait'] : null;
        $this->k_appointment = isset($data['k_appointment']) ? (string)$data['k_appointment'] : null;
        $this->k_appointment_repeat = isset($data['k_appointment_repeat']) ? (string)$data['k_appointment_repeat'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->k_service = isset($data['k_service']) ? (string)$data['k_service'] : null;
        $this->k_visit = isset($data['k_visit']) ? (string)$data['k_visit'] : null;
        $this->uid = isset($data['uid']) ? (string)$data['uid'] : null;
    }
}
