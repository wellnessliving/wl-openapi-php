<?php

namespace WlSdk\Wl\Reward\Action;

/**
 * Response from DELETE
 */
class ActionWriteDeleteResponse
{
    /**
     * The number of the clients whose earned points DELETE removed with the deleted rule.
     *
     * `null` when DELETE turned off a type of the rules, which removes no earned points.
     *
     * @var int|null
     */
    public ?int $i_client_remove = null;

    /**
     * The number of the records of the earned points that DELETE removed with the deleted rule.
     *
     * `null` when DELETE turned off a type of the rules, which removes no earned points.
     *
     * @var int|null
     */
    public ?int $i_reward_score_remove = null;

    /**
     * The sum of the points that DELETE removed with the deleted rule: the points that the clients had earned by
     * it.
     *
     * `null` when DELETE turned off a type of the rules, which removes no earned points.
     *
     * @var int|null
     */
    public ?int $i_score_remove = null;

    public function __construct(array $data)
    {
        $this->i_client_remove = isset($data['i_client_remove']) ? (int)$data['i_client_remove'] : null;
        $this->i_reward_score_remove = isset($data['i_reward_score_remove']) ? (int)$data['i_reward_score_remove'] : null;
        $this->i_score_remove = isset($data['i_score_remove']) ? (int)$data['i_score_remove'] : null;
    }
}
