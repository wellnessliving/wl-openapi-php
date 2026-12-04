<?php

namespace WlSdk\Wl\Login\Search\StaffApp;

use WlSdk\WlSdkClient;

/**
 * Performs access checks and returns a list of users, depending on the search query.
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
     * Performs access checks and returns a list of users, depending on the search query.
     *
     * When a search string is provided, returns clients whose name, email or phone matches the query within the
     * specified business. Only active clients are found, unless {@link
     * \WlSdk\Wl\Login\Search\StaffApp\ListEndpoint} is `true`: then
     * deactivated clients are found too. When the search string is empty, returns recently viewed clients. Each
     * result includes the client's name, email, phone, member ID, user key, and whether the client is active.
     *
     * The search settings of the request are not saved in the session, so they do not change the client search of
     * the back office.
     *
     * At a business with Dynamic ID the live dynamic barcode of a client is still matched first. While QUICK Auto
     * Check-In of the current staff member is on, nothing else is matched, unless
     * {@link \WlSdk\Wl\Login\Search\StaffApp\ListEndpoint} is `true`.
     *
     * @return ListEndpointGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(ListEndpointGetRequest $request): ListEndpointGetResponse
    {
        return new ListEndpointGetResponse($this->client->request('/Wl/Login/Search/StaffApp/List.json', $request->params(), 'GET'));
    }
}
