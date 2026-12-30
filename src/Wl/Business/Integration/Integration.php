<?php

namespace WlSdk\Wl\Business\Integration;

use WlSdk\WlSdkClient;

/**
 * Returns the state of the `ClassPass` and Wellhub integrations of a business and of each of its locations.
 */
class Integration
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the state of the `ClassPass` and Wellhub integrations of a business and of each of its locations.
     *
     * The current user must be a staff member of the business with the privilege to edit the business. Returns
     * whether the business turned each integration on, the state of both integrations in every location of the
     * business, removed locations included, and the classes of the business that are connected to Wellhub.
     * Changes nothing.
     *
     * @return IntegrationGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(IntegrationGetRequest $request): IntegrationGetResponse
    {
        return new IntegrationGetResponse($this->client->request('/Wl/Business/Integration/Integration.json', $request->params(), 'GET'));
    }
}
