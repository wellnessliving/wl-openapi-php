<?php

namespace WlSdk\Wl\Location;

use WlSdk\WlSdkClient;

/**
 * Creates new location or edits the existing location.
 */
class Location
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Creates new location or edits the existing location.
     *
     * When {@link \WlSdk\Wl\Location\LocationPostResponse::$k_location} is omitted, creates a new location
     * requiring {@link \WlSdk\Wl\Location\Location},
     *  {@link \WlSdk\Wl\Location\Location}, and {@link \WlSdk\Wl\Location\Location}.
     * When {@link \WlSdk\Wl\Location\LocationPostResponse::$k_location} is provided, updates only the supplied
     * fields of the existing location.
     *  Returns the key of the created or updated location.
     * An empty string in {@link \WlSdk\Wl\Location\Location}, {@link \WlSdk\Wl\Location\Location} or
     * {@link \WlSdk\Wl\Location\Location} removes the stored value of that field.
     * Changing or clearing the city, address, mail address, phone, postal code or title of an existing location
     * needs
     * the privilege to manage the general information of locations.
     *
     * When {@link \WlSdk\Wl\Location\Location} of an existing location changes, the dates of its visits,
     * appointments
     *  and staff and resource busy times are converted to the new time zone, so that their local time stays the
     * same.
     *  This can take long for a big business. If the dates cannot be converted, the error `timezone-change-fail`
     * is
     *  returned and nothing is changed.
     *
     * @return LocationPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(LocationPostRequest $request): LocationPostResponse
    {
        return new LocationPostResponse($this->client->request('/Wl/Location/Location.json', $request->params(), 'POST'));
    }
}
