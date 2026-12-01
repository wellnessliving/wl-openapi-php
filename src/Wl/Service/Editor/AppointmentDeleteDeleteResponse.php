<?php

namespace WlSdk\Wl\Service\Editor;

/**
 * Response from DELETE
 */
class AppointmentDeleteDeleteResponse
{
    /**
     * The service bundles that held the deleted appointment type, an empty list if none held it. Each element has
     * the
     * following structure:
     *
     * @var AppointmentDeleteDeleteResponseBundle[]|null
     */
    public ?array $a_bundle = null;

    public function __construct(array $data)
    {
        $this->a_bundle = isset($data['a_bundle']) ? array_map(static fn ($item) => new AppointmentDeleteDeleteResponseBundle((array)$item), (array)$data['a_bundle']) : null;
    }
}
