<?php

namespace WlSdk\Wl\Rank\Category;

/**
 * Response from POST
 */
class RankCategoryPostResponse
{
    /**
     * The belt category key.
     *
     * POST: the category to rename, or `''` to create a category; the key of the saved category is returned.
     * DELETE: the category to delete.
     *
     * @var string|null
     */
    public ?string $k_rank_category = null;

    public function __construct(array $data)
    {
        $this->k_rank_category = isset($data['k_rank_category']) ? (string)$data['k_rank_category'] : null;
    }
}
