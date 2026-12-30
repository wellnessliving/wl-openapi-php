<?php

namespace WlSdk\Wl\Tuition;

use WlSdk\WlSdkClient;

/**
 * Gets the settings of one tuition plan of the business.
 */
class TuitionPlan
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Gets the settings of one tuition plan of the business.
     *
     * Checks the access of the current user and that the plan belongs to the business, then reads the plan from
     * the
     * tuition service. The titles of the events and of the purchase options come from the business.
     *
     * @return TuitionPlanGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(TuitionPlanGetRequest $request): TuitionPlanGetResponse
    {
        return new TuitionPlanGetResponse($this->client->request('/Wl/Tuition/TuitionPlan.json', $request->params(), 'GET'));
    }
}
