<?php

namespace WlSdk\Wl\Appointment\Book\Schedule;

use WlSdk\WlSdkClient;

/**
 * Retrieves a list of available appointment booking schedule.
 */
class DayTime79
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Retrieves a list of available appointment booking schedule.
     *
     * Returns available time slots for the specified service, location, staff member, and date range.
     *  Each slot includes the start time, duration, available capacity, and staff information. Supports
     *  both frontend and backend modes, as well as asset bookings and back-to-back scheduling.
     *
     * On a client request (`uid` set, `is_staff` false), time slots with the exact same start time as the client's
     *  own confirmed bookings of the same service are excluded.
     *
     * @return DayTime79GetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(DayTime79GetRequest $request): DayTime79GetResponse
    {
        return new DayTime79GetResponse($this->client->request('/Wl/Appointment/Book/Schedule/DayTime79.json', $request->params(), 'GET'));
    }
}
