<?php

namespace WlSdk\Wl\Appointment\Book\Schedule;

use WlSdk\WlSdkClient;

/**
 * Finds and returns the next available date for appointment booking starting from the given date.
 */
class NextAvailableDay78
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Finds and returns the next available date for appointment booking starting from the given date.
     *
     * Searches forward from the specified start date until it finds a day with at least one available
     * time slot for the given service, location, and optional staff member. Returns the first available
     * date so the client side can pre-select it in the booking calendar. This request may take longer
     * than usual on production and uses an extended execution time limit.
     *
     * On a client request (`uid` set, `is_staff` false), time slots with the exact same start time as the client's
     * own confirmed bookings of the same service are excluded.
     *
     * With a list of assets (`a_resource`) instead of a service or an asset, `dt_next` is the first day, from
     * `dt_date`, when at least one listed asset can be booked, for `i_duration` when it is set. For a client, the
     * day
     * is inside the booking window of the listed assets.
     *
     * @return NextAvailableDay78GetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(NextAvailableDay78GetRequest $request): NextAvailableDay78GetResponse
    {
        return new NextAvailableDay78GetResponse($this->client->request('/Wl/Appointment/Book/Schedule/NextAvailableDay78.json', $request->params(), 'GET'));
    }
}
