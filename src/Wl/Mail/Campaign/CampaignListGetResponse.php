<?php

namespace WlSdk\Wl\Mail\Campaign;

/**
 * Response from GET
 */
class CampaignListGetResponse
{
    /**
     * Campaigns created in the range of the dates, the newest first.
     *
     * A campaign sent by several channels is listed once for each channel. The campaigns of the same moment are
     * ordered by the key of the campaign, and then by the channel.
     *
     * @var CampaignListGetResponseCampaign[]|null
     */
    public ?array $a_campaign = null;

    public function __construct(array $data)
    {
        $this->a_campaign = isset($data['a_campaign']) ? array_map(static fn ($item) => new CampaignListGetResponseCampaign((array)$item), (array)$data['a_campaign']) : null;
    }
}
