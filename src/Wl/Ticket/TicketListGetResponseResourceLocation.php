<?php

namespace WlSdk\Wl\Ticket;

class TicketListGetResponseResourceLocation
{
    /**
     * Key of the asset. The same value as `k_resource_location` of
     * {@link \WlSdk\Wl\Schedule\ClassList\ClassList68PostResponse::$a_session}.
     *
     * @var string|null
     */
    public ?string $k_resource_location = null;

    /**
     * Name of the asset in the current language.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->k_resource_location = isset($data['k_resource_location']) ? (string)$data['k_resource_location'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
