<?php

namespace WlSdk\Wl\Lead;

use WlSdk\WlSdkClient;

/**
 * Gets the lead creation settings and the lead fields of a business.
 */
class LeadPage
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Gets the lead creation settings and the lead fields of a business.
     *
     * Returns the settings applied to a new lead (the welcome email and the promotion given to the lead) and the
     * profile fields of the form of a new lead, with their order and whether they are active and required. The
     * values
     * are returned only for a business on the Advanced plan or higher, the same as the POST saves them. The
     * business
     * is taken from {@link \WlSdk\Wl\Lead\LeadPage}.
     *
     * @return LeadPageGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(LeadPageGetRequest $request): LeadPageGetResponse
    {
        return new LeadPageGetResponse($this->client->request('/Wl/Lead/LeadPage.json', $request->params(), 'GET'));
    }

    /**
     * Saves the lead creation settings, the lead fields and the lead sources of a business.
     *
     * Saves only the parts that are sent; each part needs its own privilege of the Leads section. The lead
     * creation
     * settings and the lead fields need the Advanced plan or higher: a request with them for a business below it
     * is
     * refused, and nothing of the request is saved. The lead sources are saved only when Marketing Suite is active
     * for
     * the business, and are skipped otherwise.
     *
     * @return LeadPagePostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(LeadPagePostRequest $request): LeadPagePostResponse
    {
        return new LeadPagePostResponse($this->client->request('/Wl/Lead/LeadPage.json', $request->params(), 'POST'));
    }
}
