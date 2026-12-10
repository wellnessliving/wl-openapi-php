<?php

namespace WlSdk\Wl\Profile\Activity;

use WlSdk\WlSdkClient;

/**
 * Retrieves a list of activity items to show in user profile, optionally of one group of types and with details.
 */
class ListEndpoint
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Retrieves a list of activity items to show in user profile, optionally of one group of types and with details.
     *
     * Returns the client's activity history for the specified business, filtered by an optional
     * date range and an optional group of activity types. Requires profile-view access and respects
     * activity-type visibility rules for the requesting user. On request, also returns the details of
     * every listed item: its date, type, object and description.
     *
     * @return ListEndpointGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(ListEndpointGetRequest $request): ListEndpointGetResponse
    {
        return new ListEndpointGetResponse($this->client->request('/Wl/Profile/Activity/List.json', $request->params(), 'GET'));
    }
}
