<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditDeleteResponseDeleteLinkAppointment
{
    /**
     * The date and time of the appointment, in UTC.
     *
     * @var string|null
     */
    public ?string $dtu_date = null;

    /**
     * The key of the appointment.
     *
     * @var string|null
     */
    public ?string $k_appointment = null;

    public function __construct(array $data)
    {
        $this->dtu_date = isset($data['dtu_date']) ? (string)$data['dtu_date'] : null;
        $this->k_appointment = isset($data['k_appointment']) ? (string)$data['k_appointment'] : null;
    }
}
