<?php

namespace WlSdk\Wl\Calendar\Provider;

use WlSdk\WlSdkClient;

/**
 * Returns the state of the calendar connections of the signed-in staff member.
 */
class ProviderState
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the state of the calendar connections of the signed-in staff member.
     *
     * The state is read from what is stored: Google and Microsoft are not called, no access token is refreshed and
     * nothing is written. No token of a grant is returned. The signed-in user must be an active staff member of
     * the
     * business, and the session must be allowed to use the privileges of that user: a session switched to the
     * staff
     * member by a person without the right to sign in as other users is refused.
     *
     * @return ProviderStateGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(ProviderStateGetRequest $request): ProviderStateGetResponse
    {
        return new ProviderStateGetResponse($this->client->request('/Wl/Calendar/Provider/ProviderState.json', $request->params(), 'GET'));
    }
}
