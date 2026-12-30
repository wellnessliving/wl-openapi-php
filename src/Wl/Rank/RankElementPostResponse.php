<?php

namespace WlSdk\Wl\Rank;

/**
 * Response from POST
 */
class RankElementPostResponse
{
    /**
     * The belt key.
     *
     * The belt to edit, or `''` to create a belt; the key of the saved belt is returned.
     *
     * @var string|null
     */
    public ?string $k_rank = null;

    public function __construct(array $data)
    {
        $this->k_rank = isset($data['k_rank']) ? (string)$data['k_rank'] : null;
    }
}
