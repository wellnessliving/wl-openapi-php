<?php

namespace WlSdk\Wl\Rank;

class RankOrderPostRequest
{
    /**
     * Business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of the category of the belts.
     *
     * @var string|null
     */
    public ?string $k_rank_category = null;

    /**
     * The keys of all the active belts of the category, in their new order.
     *
     * @var string[]|null
     */
    public ?array $a_rank = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_rank_category' => $this->k_rank_category,
            'a_rank' => $this->a_rank,
            ],
            static fn ($v) => $v !== null
        );
    }
}
