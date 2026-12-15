<?php

namespace WlSdk\Wl\Achieve\Eligibility\Api;

use WlSdk\WlSdkClient;

/**
 * Answers whether the offer may be shown.
 */
class Eligibility
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Answers whether the offer may be shown.
     *
     * Runs the whole rule set for the client in the business they are viewing and returns whether the offer is
     * eligible, the reason it is not, the minimum age applied and the policy version. An offer with no readable
     * policy, or a client who fails any rule, is not eligible.
     *
     * @return EligibilityGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(EligibilityGetRequest $request): EligibilityGetResponse
    {
        return new EligibilityGetResponse($this->client->request('/Wl/Achieve/Eligibility/Api/Eligibility.json', $request->params(), 'GET'));
    }
}
