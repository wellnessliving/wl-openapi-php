<?php

namespace WlSdk\Wl\Explorer\Program;

use WlSdk\WlSdkClient;

/**
 * Gets the settings and the sets of schedules of the programs of the locations.
 */
class ProgramGroupList
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Gets the settings and the sets of schedules of the programs of the locations.
     *
     * Accepts a list of location keys and, optionally, a program, and gives for each location and program the
     * settings
     * that the business made and, as classes, days of the week and start times, the sets of schedules that it
     * chose. A
     * schedule of the location, of a chosen class, on a chosen day, at a chosen time is open to the program. The
     * sets of
     * the classes that are events are not given: a program offers classes only. Without a program both are given.
     * The saved settings are given only for the locations whose Explorer Listing is on; any other
     * location gets the defaults of a program.
     *
     * @return ProgramGroupListGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(ProgramGroupListGetRequest $request): ProgramGroupListGetResponse
    {
        return new ProgramGroupListGetResponse($this->client->request('/Wl/Explorer/Program/ProgramGroupList.json', $request->params(), 'GET'));
    }
}
