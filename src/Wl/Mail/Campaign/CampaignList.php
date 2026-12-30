<?php

namespace WlSdk\Wl\Mail\Campaign;

use WlSdk\WlSdkClient;

/**
 * Lists the campaigns of the business created in the range of the dates.
 */
class CampaignList
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Lists the campaigns of the business created in the range of the dates.
     *
     * Every campaign comes with its channel, status, dates, creator and counts of the messages, the same as the
     * "Marketing Campaigns" report shows. The counts are computed at the moment of the call. A campaign without a
     * name is not listed, and the SMS and push notification campaigns are listed only while the business has an
     * active "Marketing Suite" subscription. The current user must be an active staff member of the business with
     * the access to the reports of the campaigns.
     *
     * @return CampaignListGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(CampaignListGetRequest $request): CampaignListGetResponse
    {
        return new CampaignListGetResponse($this->client->request('/Wl/Mail/Campaign/CampaignList.json', $request->params(), 'GET'));
    }
}
