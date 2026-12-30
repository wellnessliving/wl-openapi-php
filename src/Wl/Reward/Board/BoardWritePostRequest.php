<?php

namespace WlSdk\Wl\Reward\Board;

class BoardWritePostRequest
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

    /**
     * The last day of the leaderboard, a date in MySQL format, for example `2026-12-31`.
     *
     * Required when a new leaderboard is created. `null` keeps the saved date of an existing leaderboard.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * The first day of the leaderboard, a date in MySQL format, for example `2026-12-01`.
     *
     * Required when a new leaderboard is created. It may not be later than the last day. `null` keeps the saved
     * date of
     * an existing leaderboard.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * `true` to show the leaderboard to the clients, `false` to turn it off.
     *
     * `null` keeps the saved value of an existing leaderboard; a new leaderboard is turned on.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * `true` to subtract the points that the clients spent from the points that they earned, `false` to show the
     * earned points as they are.
     *
     * `null` keeps the saved value of an existing leaderboard; a new leaderboard shows the earned points as they
     * are.
     *
     * @var bool|null
     */
    public ?bool $is_subtract = null;

    /**
     * The title of the leaderboard as plain text, saved in the language of the request.
     *
     * Required when a new leaderboard is created. `null` keeps the saved title of an existing leaderboard.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_reward_board' => $this->k_reward_board,
            'dl_end' => $this->dl_end,
            'dl_start' => $this->dl_start,
            'is_active' => $this->is_active,
            'is_subtract' => $this->is_subtract,
            'text_title' => $this->text_title,
            ],
            static fn ($v) => $v !== null
        );
    }
}
