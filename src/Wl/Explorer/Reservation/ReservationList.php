<?php

namespace WlSdk\Wl\Explorer\Reservation;

use WlSdk\WlSdkClient;

/**
 * Retrieves the reservations that the client made through Explorer.
 */
class ReservationList
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Retrieves the reservations that the client made through Explorer.
     *
     * Returns the upcoming and the past reservations of the signed-in client in all the businesses, ordered by the
     * date of
     * the session, with the source of each one. Used to populate the list of the reservations in the application
     * of
     * Explorer.
     *
     * @return ReservationListGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(ReservationListGetRequest $request): ReservationListGetResponse
    {
        return new ReservationListGetResponse($this->client->request('/Wl/Explorer/Reservation/ReservationList.json', $request->params(), 'GET'));
    }
}
