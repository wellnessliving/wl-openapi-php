<?php

namespace WlSdk\Wl\Service\Editor;

class AppointmentDeleteDeleteRequest
{
    /**
     * The key of the business of the appointment type.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of the appointment type to delete.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_service' => $this->k_service,
            ],
            static fn ($v) => $v !== null
        );
    }
}
