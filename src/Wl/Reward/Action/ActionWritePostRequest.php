<?php

namespace WlSdk\Wl\Reward\Action;

class ActionWritePostRequest
{
    /**
     * Promotions' list.
     *
     * `null` if not set yet.
     *
     * @var string[]|null
     */
    public ?array $a_promotion = null;

    /**
     * Maximum count of score.
     *
     * `null` if not set yet.
     *
     * @var int|null
     */
    public ?int $i_cap = null;

    /**
     * Count of the duration period.
     *
     * `null` if not set yet.
     *
     * @var int|null
     */
    public ?int $i_count = null;

    /**
     * Score of the reward.
     *
     * `null` if not set yet.
     *
     * @var int|null
     */
    public ?int $i_score = null;

    /**
     * Period to apply maximum count of score.
     *
     * `null` if not set yet.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_cap = null;

    /**
     * Type of a period.
     *
     * `null` if not set yet.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_duration = null;

    /**
     * Flag to define points type (account credits or points) in the 'Refer-a-Friend' section on the 'Enable
     * Points' page.
     * `true`, if these are account credits.
     * `false`, if these are points.
     * `null` if field left unchanged.
     *
     * @var bool|null
     */
    public ?bool $is_account_credit = null;

    /**
     * Whether auto-renewal is enabled for this reward action.
     *
     * @var bool|null
     */
    public ?bool $is_auto_renewal = null;

    /**
     * Whether the clients see the custom rule.
     *
     * `true` if the clients see the rule, `false` if they do not. `null` leaves it unchanged. Only a custom rule
     * takes
     * it.
     *
     * @var bool|null
     */
    public ?bool $is_public = null;

    /**
     * Business key.
     *
     * `null` if not set yet.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Class ID.
     *
     * `null` if not set yet.
     *
     * @var string|null
     */
    public ?string $k_class = null;

    /**
     * Promotion key.
     *
     * `null` if not set yet.
     *
     * @var string|null
     */
    public ?string $k_promotion = null;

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
     * Service key.
     *
     * `null` if not set yet.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    /**
     * Shop product ID.
     *
     * `null` if not set yet.
     *
     * @var string|null
     */
    public ?string $k_shop_product = null;

    /**
     * The title of the custom rule.
     *
     * The spaces around it are removed; it may not be empty and is at most 2048 characters long. `null` leaves it
     * unchanged. Only a custom rule takes it.
     *
     * @var string|null
     */
    public ?string $s_title = null;

    public function params(): array
    {
        return array_filter(
            [
            'a_promotion' => $this->a_promotion,
            'i_cap' => $this->i_cap,
            'i_count' => $this->i_count,
            'i_score' => $this->i_score,
            'id_cap' => $this->id_cap,
            'id_duration' => $this->id_duration,
            'is_account_credit' => $this->is_account_credit,
            'is_auto_renewal' => $this->is_auto_renewal,
            'is_public' => $this->is_public,
            'k_business' => $this->k_business,
            'k_class' => $this->k_class,
            'k_promotion' => $this->k_promotion,
            'k_reward_action' => $this->k_reward_action,
            'k_service' => $this->k_service,
            'k_shop_product' => $this->k_shop_product,
            's_title' => $this->s_title,
            ],
            static fn ($v) => $v !== null
        );
    }
}
