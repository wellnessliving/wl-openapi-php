<?php

namespace WlSdk\Wl\Integration\GoHighLevel\Location;

use WlSdk\WlSdkClient;

/**
 * Gets the `GoHighLevel` connection of every location of the business.
 */
class LocationList
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Gets the `GoHighLevel` connection of every location of the business.
     *
     * Returns every active location of the business, or of the franchisees of a franchisor, with its connection
     * data: the dates of the connection and of the last change of the token, the name of the `GoHighLevel` account
     * and the `GoHighLevel` location ID. Neither a token nor the result of a synchronization is returned. The
     * caller
     * must be allowed to manage the `GoHighLevel` integration of the business.
     *
     * @return LocationListGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(LocationListGetRequest $request): LocationListGetResponse
    {
        return new LocationListGetResponse($this->client->request('/Wl/Integration/GoHighLevel/Location/LocationList.json', $request->params(), 'GET'));
    }
}
