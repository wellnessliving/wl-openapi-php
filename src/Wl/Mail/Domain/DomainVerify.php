<?php

namespace WlSdk\Wl\Mail\Domain;

use WlSdk\WlSdkClient;

/**
 * Saves the email domain of the business and returns the DNS records that verify it.
 */
class DomainVerify
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Saves the email domain of the business and returns the DNS records that verify it.
     *
     * The domain replaces the earlier domain of the business, if there is one. Where another business of the same
     * franchise already has this domain and its verification has not failed, its DNS records and its status are
     * copied; otherwise new records are requested from Amazon SES, and the domain waits for the verification,
     * which is
     * checked in the background. A domain that a business outside the franchise has is refused.
     *
     * @return DomainVerifyPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(DomainVerifyPostRequest $request): DomainVerifyPostResponse
    {
        return new DomainVerifyPostResponse($this->client->request('/Wl/Mail/Domain/DomainVerify.json', $request->params(), 'POST'));
    }
}
