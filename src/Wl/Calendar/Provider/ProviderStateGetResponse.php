<?php

namespace WlSdk\Wl\Calendar\Provider;

/**
 * Response from GET
 */
class ProviderStateGetResponse
{
    /**
     * The state of the connection of the calendar of the signed-in user for each calendar provider: the Google
     * calendar
     * first, then the Microsoft calendar. Every element has the following structure:
     *
     * @var ProviderStateGetResponseProvider[]|null
     */
    public ?array $a_provider = null;

    public function __construct(array $data)
    {
        $this->a_provider = isset($data['a_provider']) ? array_map(static fn ($item) => new ProviderStateGetResponseProvider((array)$item), (array)$data['a_provider']) : null;
    }
}
