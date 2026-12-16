<?php

namespace WlSdk\Wl\Holiday\Edit;

use WlSdk\WlSdkClient;

/**
 * Returns the clients whose visits a closed day would cancel.
 */
class HolidayAffect
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the clients whose visits a closed day would cancel.
     *
     * Lists the clients who have booked or wait-listed visits on the dates of the closed day, to the classes, the
     * events and the services that it cancels, in its locations or, for the whole business, in all the locations
     * of
     * the business. Nothing is saved.
     *
     * @return HolidayAffectGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(HolidayAffectGetRequest $request): HolidayAffectGetResponse
    {
        return new HolidayAffectGetResponse($this->client->request('/Wl/Holiday/Edit/HolidayAffect.json', $request->params(), 'GET'));
    }
}
