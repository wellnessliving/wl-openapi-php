<?php

namespace WlSdk\Wl\Reward\Action;

class ActionWriteDeleteRequest
{
    /**
     * The type of the rules.
     *
     * PUT: the type to turn on. It is a custom rule or a type that has a category on the page of the rules. A type
     * that
     * belongs to a service, such as visits of classes, is refused when that service is turned off in the business.
     *
     * DELETE: the type to turn off, with all its rules. Its rules and their settings are kept, and PUT of the same
     * type
     * restores them. `null` to delete one rule by `k_reward_action` instead. Exactly one of the two is sent.
     *
     * @var int|null
     * @see \WlSdk\RsRewardScoreSid
     */
    public ?int $id_reward_score = null;

    /**
     * Business key.
     *
     * `null` if not set yet.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Reward action ID.
     *
     * `null` if not set yet.
     *
     * DELETE: the rule to delete, with the points that the clients earned by it. Only a rule of a type that may
     * have
     * several rules is deleted. `null` to turn off a type of the rules by `id_reward_score` instead.
     *
     * @var string|null
     */
    public ?string $k_reward_action = null;

    /**
     * The category of a custom rule.
     *
     * Required by PUT and DELETE of a custom rule: PUT creates the custom rule in this category, DELETE turns off
     * the
     * custom rules of this category. The category belongs to the business. Ignored for the other types.
     *
     * @var string|null
     */
    public ?string $k_reward_action_category = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_reward_score' => $this->id_reward_score,
            'k_business' => $this->k_business,
            'k_reward_action' => $this->k_reward_action,
            'k_reward_action_category' => $this->k_reward_action_category,
            ],
            static fn ($v) => $v !== null
        );
    }
}
