<?php

namespace WlSdk\Wl\Reward\Board;

class BoardWritePostResponseRewardBoard
{
    /**
     * The last day of the leaderboard, a date in MySQL format, for example `2026-12-31`.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * The first day of the leaderboard, a date in MySQL format, for example `2026-12-01`.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * `true` if the clients see the leaderboard, `false` if it is turned off.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * `true` if the points that the clients spent are subtracted from the points that they earned,
     * `false` if the earned points are shown as they are.
     *
     * @var bool|null
     */
    public ?bool $is_subtract = null;

    /**
     * The key of the leaderboard: the key of the new one when a new leaderboard is created.
     *
     * @var string|null
     */
    public ?string $k_reward_board = null;

    /**
     * The title of the leaderboard as plain text, in the language of the request, or in the nearest language that
     * the leaderboard has a title in. An empty string if the leaderboard has no title in any language.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->dl_end = isset($data['dl_end']) ? (string)$data['dl_end'] : null;
        $this->dl_start = isset($data['dl_start']) ? (string)$data['dl_start'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->is_subtract = isset($data['is_subtract']) ? (bool)$data['is_subtract'] : null;
        $this->k_reward_board = isset($data['k_reward_board']) ? (string)$data['k_reward_board'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
