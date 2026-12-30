<?php

namespace WlSdk\Wl\Rank\Category;

/**
 * Response from DELETE
 */
class RankCategoryDeleteResponse
{
    /**
     * The belts that the delete removed with the category. Each element is an array with the following
     * information:
     *
     * @var RankCategoryDeleteResponseRankDelete[]|null
     */
    public ?array $a_rank_delete = null;

    /**
     * The number of the clients who had a belt of the deleted category. The delete removed these belts of the
     * clients.
     *
     * @var int|null
     */
    public ?int $i_client_delete = null;

    public function __construct(array $data)
    {
        $this->a_rank_delete = isset($data['a_rank_delete']) ? array_map(static fn ($item) => new RankCategoryDeleteResponseRankDelete((array)$item), (array)$data['a_rank_delete']) : null;
        $this->i_client_delete = isset($data['i_client_delete']) ? (int)$data['i_client_delete'] : null;
    }
}
