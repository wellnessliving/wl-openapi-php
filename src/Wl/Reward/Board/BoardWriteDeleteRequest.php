<?php

namespace WlSdk\Wl\Reward\Board;

class BoardWriteDeleteRequest
{
    /**
     * The key of the business of the leaderboard.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of the leaderboard.
     *
     * `null` creates a new leaderboard (POST). Required to remove a leaderboard (DELETE).
     *
     * @var string|null
     */
    public ?string $k_reward_board = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_reward_board' => $this->k_reward_board,
            ],
            static fn ($v) => $v !== null
        );
    }
}
