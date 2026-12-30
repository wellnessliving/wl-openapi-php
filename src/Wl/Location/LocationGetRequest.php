<?php

namespace WlSdk\Wl\Location;

class LocationGetRequest
{
    /**
     * The key of the business, for a GET request.
     * This field is required for a GET request. `null` if it is not sent: the request is then refused.
     *
     * @var string|null
     */
    public ?string $k_business_get = null;

    /**
     * The key of the location, for a GET request.
     * This field is required for a GET request. `null` if it is not sent: the request is then refused.
     *
     * @var string|null
     */
    public ?string $k_location_get = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business_get' => $this->k_business_get,
            'k_location_get' => $this->k_location_get,
            ],
            static fn ($v) => $v !== null
        );
    }
}
