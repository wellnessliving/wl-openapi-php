<?php

namespace WlSdk\Wl\Integration\GoHighLevel\Location;

/**
 * Response from GET
 */
class LocationListGetResponse
{
    /**
     * The locations of the business, in the order of the setup page of the `GoHighLevel` integration: the
     * connected
     * locations first, then the others, each group in the descending order of the titles of the locations.
     *
     * @var LocationListGetResponseLocation[]|null
     */
    public ?array $a_location = null;

    public function __construct(array $data)
    {
        $this->a_location = isset($data['a_location']) ? array_map(static fn ($item) => new LocationListGetResponseLocation((array)$item), (array)$data['a_location']) : null;
    }
}
