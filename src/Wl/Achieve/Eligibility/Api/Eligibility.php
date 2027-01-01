<?php

namespace WlSdk\Wl\Achieve\Eligibility\Api;

use WlSdk\WlSdkClient;

/**
 * Answers whether the client passes the platform rules, and gives the facts for the policy of an offer.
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
     * Answers whether the client passes the platform rules, and gives the facts for the policy of an offer.
     *
     * Weighs the rules that hold for every health offer for the client in the business they are viewing. A client
     * who
     * passes them gets the facts: the age and the states of the client, the category and the type of the business,
     * for how long
     * it has been paying and whether it is a part of a franchise. A client who does not pass gets the reason
     * and no facts, and no health offer may be shown to them.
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
