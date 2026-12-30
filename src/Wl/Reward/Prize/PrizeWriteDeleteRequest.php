<?php

namespace WlSdk\Wl\Reward\Prize;

class PrizeWriteDeleteRequest
{
    /**
     * The type of the prizes.
     *
     * POST: the type of the prize to add. Required without `k_reward_prize`, and not sent with it. A type that was
     * turned off before is turned on again with its old prizes instead, and the sent fields are not applied then.
     *
     * DELETE: the type to turn off, with all its prizes. Its prizes keep their settings, and POST of the same type
     * turns them on again. `null` to delete one prize by `k_reward_prize` instead. Exactly one of the two is sent.
     *
     * The type {@link \WlSdk\RsRewardPrizeSid} is refused.
     *
     * @var int|null
     * @see \WlSdk\RsRewardPrizeSid
     */
    public ?int $id_reward_prize = null;

    /**
     * The key of the business.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of the prize.
     *
     * POST: the prize to change. `null` to add a prize of `id_reward_prize`.
     *
     * DELETE: the prize to delete for good. `null` to turn off a type of the prizes by `id_reward_prize` instead.
     *
     * The prize belongs to the business and is active: a prize of a type that is turned off is refused.
     *
     * @var string|null
     */
    public ?string $k_reward_prize = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_reward_prize' => $this->id_reward_prize,
            'k_business' => $this->k_business,
            'k_reward_prize' => $this->k_reward_prize,
            ],
            static fn ($v) => $v !== null
        );
    }
}
