<?php

namespace WlSdk\Wl\Mail\Campaign;

/**
 * Response from GET
 */
class CampaignRecipientListGetResponse
{
    /**
     * Messages of the campaign on the requested page, the newest first.
     *
     * @var CampaignRecipientListGetResponseRecipient[]|null
     */
    public ?array $a_recipient = null;

    /**
     * Number of the messages of the campaign, the page not applied.
     *
     * A client knows by it how many pages the list has, see `PAGE_SIZE`. `0` while
     * the campaign sent no message. The history of one channel is read up to 40000 messages, the newest first, so
     * a
     * longer history is cut: the count is the number of the messages read, and the older messages of that channel
     * are
     * not listed.
     *
     * @var int|null
     */
    public ?int $i_count = null;

    public function __construct(array $data)
    {
        $this->a_recipient = isset($data['a_recipient']) ? array_map(static fn ($item) => new CampaignRecipientListGetResponseRecipient((array)$item), (array)$data['a_recipient']) : null;
        $this->i_count = isset($data['i_count']) ? (int)$data['i_count'] : null;
    }
}
