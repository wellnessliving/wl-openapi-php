<?php

namespace WlSdk\Wl\Holiday;

use WlSdk\WlSdkClient;

/**
 * Lists the closed days of the business.
 */
class HolidayList
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Lists the closed days of the business.
     *
     * Returns a page of the closed days of the business that were not removed: those of the chosen quick filter
     * that
     * match the search, in the chosen order. Also returns the numbers of the closed days of each quick filter that
     * match the search, for the counters of the filters. A closed day is listed whatever the access of the user to
     * its locations, and its fields `can_edit` and `can_remove` tell whether the user may edit and remove it.
     *
     * @return HolidayListGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(HolidayListGetRequest $request): HolidayListGetResponse
    {
        return new HolidayListGetResponse($this->client->request('/Wl/Holiday/HolidayList.json', $request->params(), 'GET'));
    }
}
