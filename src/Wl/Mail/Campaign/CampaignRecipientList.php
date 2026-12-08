<?php

namespace WlSdk\Wl\Mail\Campaign;

use WlSdk\WlSdkClient;

/**
 * Lists the messages that the campaign sent and the delivery status of each one.
 */
class CampaignRecipientList
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Lists the messages that the campaign sent and the delivery status of each one.
     *
     * The list is paged: a page holds `PAGE_SIZE` messages, and the page with the
     * number {@link \WlSdk\Wl\Mail\Campaign\CampaignRecipientList} is returned, the newest messages first. The
     * messages of the
     * same moment are ordered by the recipient. An e-mail that was sent to an address without a user is not
     * listed.
     * The current user must be a staff member of the business, and the plan of the business must give the access
     * to
     * the campaigns.
     *
     * @return CampaignRecipientListGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(CampaignRecipientListGetRequest $request): CampaignRecipientListGetResponse
    {
        return new CampaignRecipientListGetResponse($this->client->request('/Wl/Mail/Campaign/CampaignRecipientList.json', $request->params(), 'GET'));
    }
}
