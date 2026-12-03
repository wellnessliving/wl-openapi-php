<?php

namespace WlSdk\Wl\Reward\Action;

/**
 * Response from PUT
 */
class ActionWritePutResponse
{
    /**
     * The keys of the rules that PUT turned on.
     *
     * One key when a new rule is created. When the type of the rules was turned off before, the keys of all its
     * old
     * rules, which are restored with their settings.
     *
     * @var string[]|null
     */
    public ?array $a_reward_action = null;

    public function __construct(array $data)
    {
        $this->a_reward_action = isset($data['a_reward_action']) ? (array)$data['a_reward_action'] : null;
    }
}
