<?php

namespace WlSdk\Wl\Rank\Category;

class RankCategoryDeleteRequest
{
    /**
     * Business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The belt category key.
     *
     * POST: the category to rename, or `''` to create a category; the key of the saved category is returned.
     * DELETE: the category to delete.
     *
     * @var string|null
     */
    public ?string $k_rank_category = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_rank_category' => $this->k_rank_category,
            ],
            static fn ($v) => $v !== null
        );
    }
}
