<?php

namespace WlSdk\Wl\Reward\Board;

/**
 * Response from POST
 */
class BoardWritePostResponse
{
    /**
     * The leaderboard as it is saved:
     *
     * @var BoardWritePostResponseRewardBoard|null
     */
    public ?BoardWritePostResponseRewardBoard $a_reward_board = null;

    public function __construct(array $data)
    {
        $this->a_reward_board = isset($data['a_reward_board']) ? new BoardWritePostResponseRewardBoard((array)$data['a_reward_board']) : null;
    }
}
