<?php

namespace WlSdk\Wl\Business\Config;

use WlSdk\WlSdkClient;

/**
 * Gets the booking, cancellation and wait list policies of a business, and its penalties.
 */
class BusinessPolicy
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Gets the booking, cancellation and wait list policies of a business, and its penalties.
     *
     * The result holds the values of the page "Business Policies" of the setup of the business, the same values
     * that
     * the method POST takes. The result also holds the return-visit policy of the section "Cancellation" of the
     * page,
     * which the method POST does not take: `can_return_penalty`, `can_return_truancy`, `a_return_penalty` and
     * `a_return_truancy`. The current user needs the privilege to edit the business policies in the business.
     *
     * @return BusinessPolicyGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(BusinessPolicyGetRequest $request): BusinessPolicyGetResponse
    {
        return new BusinessPolicyGetResponse($this->client->request('/Wl/Business/Config/BusinessPolicy.json', $request->params(), 'GET'));
    }

    /**
     * Saves the booking, cancellation and wait list policies of a business, and its penalties.
     *
     * Only the fields that are sent are changed: a field that is not sent, or is `null`, keeps the value that the
     * business has. The other settings of the business stay as they are. The checks and the values kept while a
     * switch is off are the ones of the page "Business Policies" of the setup of the business. The result holds
     * all
     * the policies and the penalties after the change. The current user needs the privilege to edit the business
     * policies in the business.
     *
     * @return BusinessPolicyPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(BusinessPolicyPostRequest $request): BusinessPolicyPostResponse
    {
        return new BusinessPolicyPostResponse($this->client->request('/Wl/Business/Config/BusinessPolicy.json', $request->params(), 'POST'));
    }
}
