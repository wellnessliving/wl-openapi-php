<?php

namespace WlSdk\Wl\Staff\Passkey;

use WlSdk\WlSdkClient;

/**
 * Lists the additions and the removals of the passkeys of the business.
 */
class PasskeyActivity
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Lists the additions and the removals of the passkeys of the business.
     *
     * The list is paged: a page holds `PAGE_SIZE` events, and the page with the number
     * {@link \WlSdk\Wl\Staff\Passkey\PasskeyActivity} is returned, the newest events first. The events are those
     * of the passkeys
     * that were registered in the business, whoever made the change and wherever it was made.
     *
     * @return PasskeyActivityGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(PasskeyActivityGetRequest $request): PasskeyActivityGetResponse
    {
        return new PasskeyActivityGetResponse($this->client->request('/Wl/Staff/Passkey/PasskeyActivity.json', $request->params(), 'GET'));
    }
}
