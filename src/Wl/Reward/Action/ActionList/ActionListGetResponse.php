<?php

namespace WlSdk\Wl\Reward\Action\ActionList;

/**
 * Response from GET
 */
class ActionListGetResponse
{
    /**
     * The reward rules of the business, in the order of the staff page of the rewards.
     *
     * Every element has the following structure:
     *
     * @var ActionListGetResponseRewardAction[]|null
     */
    public ?array $a_reward_action = null;

    public function __construct(array $data)
    {
        $this->a_reward_action = isset($data['a_reward_action']) ? array_map(static fn ($item) => new ActionListGetResponseRewardAction((array)$item), (array)$data['a_reward_action']) : null;
    }
}
