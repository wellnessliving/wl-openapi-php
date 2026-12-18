<?php

namespace WlSdk\Wl\Mail\Campaign;

class CampaignListGetRequest
{
    /**
     * Last day of the range of the dates of creation of the campaigns, in the time zone of the business.
     *
     * Required. A malformed date and a date before {@link \WlSdk\Wl\Mail\Campaign\CampaignList} are refused.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * First day of the range of the dates of creation of the campaigns, in the time zone of the business.
     *
     * Required. A malformed date is refused.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * Key of the business whose campaigns to list.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Part of the name of the campaign to search, the case ignored.
     *
     * At most 64 bytes. An empty string to list the campaigns with any name.
     *
     * @var string|null
     */
    public ?string $text_search = null;

    public function params(): array
    {
        return array_filter(
            [
            'dl_end' => $this->dl_end,
            'dl_start' => $this->dl_start,
            'k_business' => $this->k_business,
            'text_search' => $this->text_search,
            ],
            static fn ($v) => $v !== null
        );
    }
}
