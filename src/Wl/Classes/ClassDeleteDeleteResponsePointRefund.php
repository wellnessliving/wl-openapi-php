<?php

namespace WlSdk\Wl\Classes;

class ClassDeleteDeleteResponsePointRefund
{
    /**
     * The points returned to the client.
     *
     * @var int|null
     */
    public ?int $i_score = null;

    /**
     * The key of the claimed prize.
     *
     * @var string|null
     */
    public ?string $k_login_prize = null;

    /**
     * The key of the removed reward prize that the client claimed. One of the prizes of
     * {@link \WlSdk\Wl\Classes\ClassDeleteDeleteResponse::$a_reward_prize}.
     *
     * @var string|null
     */
    public ?string $k_reward_prize = null;

    /**
     * The key of the client.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function __construct(array $data)
    {
        $this->i_score = isset($data['i_score']) ? (int)$data['i_score'] : null;
        $this->k_login_prize = isset($data['k_login_prize']) ? (string)$data['k_login_prize'] : null;
        $this->k_reward_prize = isset($data['k_reward_prize']) ? (string)$data['k_reward_prize'] : null;
        $this->uid = isset($data['uid']) ? (string)$data['uid'] : null;
    }
}
