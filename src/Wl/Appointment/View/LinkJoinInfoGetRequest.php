<?php

namespace WlSdk\Wl\Appointment\View;

class LinkJoinInfoGetRequest
{
    /**
     * Key of the appointment.
     *
     * @var string|null
     */
    public ?string $k_appointment = null;

    /**
     * Key of the business to which the appointment belongs.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_appointment' => $this->k_appointment,
            'k_business' => $this->k_business,
            ],
            static fn ($v) => $v !== null
        );
    }
}
