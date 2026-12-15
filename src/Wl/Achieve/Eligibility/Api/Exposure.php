<?php

namespace WlSdk\Wl\Achieve\Eligibility\Api;

use WlSdk\WlSdkClient;

/**
 * Records the action.
 */
class Exposure
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Records the action.
     *
     * Writes one exposure action for the client - the offer was shown, or the client closed the slide-out - so the
     * suppression rules can hold the offer back later. The action is accepted only for an offer that has a
     * reviewed
     * configuration.
     *
     * @return ExposurePostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(ExposurePostRequest $request): ExposurePostResponse
    {
        return new ExposurePostResponse($this->client->request('/Wl/Achieve/Eligibility/Api/Exposure.json', $request->params(), 'POST'));
    }
}
