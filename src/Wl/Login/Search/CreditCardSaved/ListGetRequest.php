<?php

namespace WlSdk\Wl\Login\Search\CreditCardSaved;

class ListGetRequest
{
    /**
     * Number of the page to return, `1` for the first one.
     *
     * A page beyond the end of the list is empty, while {@link
     * \WlSdk\Wl\Login\Search\CreditCardSaved\ListEndpointGetResponse::$i_count} still tells how many clients the
     * search finds. The search gives at most 262144 clients at once, so a page number above the last possible page
     * is refused.
     *
     * @var int|null
     */
    public ?int $i_page = 1;

    /**
     * `true` to list the clients with a saved credit card.
     *
     * `false` to list the clients without a saved credit card.
     *
     * @var bool|null
     */
    public ?bool $is_saved = null;

    /**
     * Key of the business whose clients to list.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    public function params(): array
    {
        return array_filter(
            [
            'i_page' => $this->i_page,
            'is_saved' => $this->is_saved,
            'k_business' => $this->k_business,
            ],
            static fn ($v) => $v !== null
        );
    }
}
