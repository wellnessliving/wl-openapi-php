<?php

namespace WlSdk\Wl\Service\Editor;

class AppointmentDeleteDeleteResponseBundle
{
    /**
     * `true` if the bundle was left with fewer than two appointment types and is turned off now, `false` if it
     * keeps enough appointment types and stays as it was.
     *
     * @var bool|null
     */
    public ?bool $is_off = null;

    /**
     * The key of the service bundle.
     *
     * @var string|null
     */
    public ?string $k_service_bundle = null;

    public function __construct(array $data)
    {
        $this->is_off = isset($data['is_off']) ? (bool)$data['is_off'] : null;
        $this->k_service_bundle = isset($data['k_service_bundle']) ? (string)$data['k_service_bundle'] : null;
    }
}
