<?php

namespace WlSdk\Wl\Resource\Schedule\Edit;

class EditDeleteResponseBooking
{
    /**
     * Start of the appointment, in the time zone of its location, in MySQL format.
     *
     * @var string|null
     */
    public ?string $dt_start_local = null;

    /**
     * `true` if the client is booked, `false` if the client already attended.
     *
     * @var bool|null
     */
    public ?bool $is_book = null;

    /**
     * Key of the appointment.
     *
     * @var string|null
     */
    public ?string $k_appointment = null;

    /**
     * Email of the client. Empty if the current user may not see the details of the clients.
     *
     * @var string|null
     */
    public ?string $text_mail = null;

    /**
     * Full name of the client.
     *
     * @var string|null
     */
    public ?string $text_name = null;

    /**
     * Cell phone of the client. Empty if the current user may not see the details of the clients.
     *
     * @var string|null
     */
    public ?string $text_phone = null;

    /**
     * Key of the client.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function __construct(array $data)
    {
        $this->dt_start_local = isset($data['dt_start_local']) ? (string)$data['dt_start_local'] : null;
        $this->is_book = isset($data['is_book']) ? (bool)$data['is_book'] : null;
        $this->k_appointment = isset($data['k_appointment']) ? (string)$data['k_appointment'] : null;
        $this->text_mail = isset($data['text_mail']) ? (string)$data['text_mail'] : null;
        $this->text_name = isset($data['text_name']) ? (string)$data['text_name'] : null;
        $this->text_phone = isset($data['text_phone']) ? (string)$data['text_phone'] : null;
        $this->uid = isset($data['uid']) ? (string)$data['uid'] : null;
    }
}
