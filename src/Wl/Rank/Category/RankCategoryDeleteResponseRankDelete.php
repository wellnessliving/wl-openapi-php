<?php

namespace WlSdk\Wl\Rank\Category;

class RankCategoryDeleteResponseRankDelete
{
    /**
     * The belt key.
     *
     * @var string|null
     */
    public ?string $k_rank = null;

    /**
     * The belt title.
     *
     * @var string|null
     */
    public ?string $text_rank = null;

    public function __construct(array $data)
    {
        $this->k_rank = isset($data['k_rank']) ? (string)$data['k_rank'] : null;
        $this->text_rank = isset($data['text_rank']) ? (string)$data['text_rank'] : null;
    }
}
