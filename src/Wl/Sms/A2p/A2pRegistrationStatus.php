<?php

namespace WlSdk\Wl\Sms\A2p;

use WlSdk\WlSdkClient;

/**
 * Returns the status of the A2P 10DLC registration of the business.
 */
class A2pRegistrationStatus
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the status of the A2P 10DLC registration of the business.
     *
     * The status is the one stored by the last check of the registration; a request does not ask the SMS service
     * provider for a newer one. The current user must be a staff member of the business who may manage the SMS
     * settings of the business.
     *
     * @return A2pRegistrationStatusGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(A2pRegistrationStatusGetRequest $request): A2pRegistrationStatusGetResponse
    {
        return new A2pRegistrationStatusGetResponse($this->client->request('/Wl/Sms/A2p/A2pRegistrationStatus.json', $request->params(), 'GET'));
    }
}
