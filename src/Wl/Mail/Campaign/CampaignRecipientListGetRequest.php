<?php

namespace WlSdk\Wl\Mail\Campaign;

class CampaignRecipientListGetRequest
{
    /**
     * Number of the page to return, `1` for the first one.
     *
     * A page beyond the end of the list is empty, while {@link
     * \WlSdk\Wl\Mail\Campaign\CampaignRecipientListGetResponse::$i_count} still tells how
     * many messages the campaign has.
     *
     * @var int|null
     */
    public ?int $i_page = 1;

    /**
     * Key of the business of the campaign.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the campaign whose recipients to list.
     *
     * @var string|null
     */
    public ?string $k_mail_pattern_live = null;

    public function params(): array
    {
        return array_filter(
            [
            'i_page' => $this->i_page,
            'k_business' => $this->k_business,
            'k_mail_pattern_live' => $this->k_mail_pattern_live,
            ],
            static fn ($v) => $v !== null
        );
    }
}
