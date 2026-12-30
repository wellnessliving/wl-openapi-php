<?php

namespace WlSdk\Wl\Classes;

class ClassDeleteDeleteResponseRewardPrize
{
    /**
     * The key of the removed reward prize.
     *
     * @var string|null
     */
    public ?string $k_reward_prize = null;

    /**
     * The description of the removed reward prize.
     *
     * @var string|null
     */
    public ?string $text_description = null;

    public function __construct(array $data)
    {
        $this->k_reward_prize = isset($data['k_reward_prize']) ? (string)$data['k_reward_prize'] : null;
        $this->text_description = isset($data['text_description']) ? (string)$data['text_description'] : null;
    }
}
