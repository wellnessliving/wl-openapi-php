<?php

namespace WlSdk\Wl\Reward\Action\ActionList;

class ActionListGetResponseRewardAction
{
    /**
     * Keys of the purchase options that earn the points of a rule of the type
     * {@link \WlSdk\RsRewardScoreSid}. An empty list for such a rule means all the purchase options.
     * Always an empty list for the rules of the other types.
     *
     * @var string[]|null
     */
    public ?array $a_promotion = null;

    /**
     * The maximum number of points that a client may earn by the rule in the period `id_cap`.
     * `0` means that the rule gives no points, `null` means that there is no cap.
     *
     * @var int|null
     */
    public ?int $i_cap = null;

    /**
     * How many times the action is to be done to earn the points.
     *
     * @var int|null
     */
    public ?int $i_count = null;

    /**
     * The number of points that the rule gives. `0` is a valid value: such a rule is listed too.
     *
     * @var int|null
     */
    public ?int $i_score = null;

    /**
     * The period of the cap `i_cap`. One of {@link \WlSdk\ADurationSid} constants. `null` if the period is not
     * set.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_cap = null;

    /**
     * The period in which the action is to be done `i_count` times. One of {@link \WlSdk\ADurationSid} constants.
     * `null` if the period is not set.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_duration = null;

    /**
     * The type of the rule. One of {@link \WlSdk\RsRewardScoreSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsRewardScoreSid
     */
    public ?int $id_reward_score = null;

    /**
     * `true` if the rule gives account credits, `false` if it gives points.
     *
     * @var bool|null
     */
    public ?bool $is_account_credit = null;

    /**
     * `true` if the rule gives the points every time a purchase option of the referred client auto-renews,
     * `false` if only at the first purchase.
     *
     * @var bool|null
     */
    public ?bool $is_auto_renewal = null;

    /**
     * `true` if clients see the rule and may report that they have done its action, `false` if only the staff
     * gives its points. It matters for the rules of the type {@link \WlSdk\RsRewardScoreSid} alone.
     *
     * @var bool|null
     */
    public ?bool $is_public = null;

    /**
     * The class or the event of a rule of the type {@link \WlSdk\RsRewardScoreSid} or
     * {@link \WlSdk\RsRewardScoreSid}. `null` if the rule is of another type, or if any class or
     * event earns the points.
     *
     * @var string|null
     */
    public ?string $k_class = null;

    /**
     * The purchase option of a rule of the type {@link \WlSdk\RsRewardScoreSid}. `null` if the rule
     * is of another type, or if any purchase option earns the points.
     *
     * @var string|null
     */
    public ?string $k_promotion = null;

    /**
     * The key of the rule.
     *
     * @var string|null
     */
    public ?string $k_reward_action = null;

    /**
     * The category of the business that holds the rule. `null` if the rule is in the default category of its
     * type.
     *
     * @var string|null
     */
    public ?string $k_reward_action_category = null;

    /**
     * The appointment type of a rule of the type {@link \WlSdk\RsRewardScoreSid}. `null` if the
     * rule is of another type, or if any appointment earns the points.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    /**
     * The product of a rule of the type {@link \WlSdk\RsRewardScoreSid}. `null` if the rule is of
     * another type, or if any product earns the points.
     *
     * @var string|null
     */
    public ?string $k_shop_product = null;

    /**
     * The title of the rule, as the staff typed it. `null` if the rule has no title of its own: the rules of the
     * default types are named by their type.
     *
     * @var string|null
     */
    public ?string $s_title = null;

    public function __construct(array $data)
    {
        $this->a_promotion = isset($data['a_promotion']) ? (array)$data['a_promotion'] : null;
        $this->i_cap = isset($data['i_cap']) ? (int)$data['i_cap'] : null;
        $this->i_count = isset($data['i_count']) ? (int)$data['i_count'] : null;
        $this->i_score = isset($data['i_score']) ? (int)$data['i_score'] : null;
        $this->id_cap = isset($data['id_cap']) ? (int)$data['id_cap'] : null;
        $this->id_duration = isset($data['id_duration']) ? (int)$data['id_duration'] : null;
        $this->id_reward_score = isset($data['id_reward_score']) ? (int)$data['id_reward_score'] : null;
        $this->is_account_credit = isset($data['is_account_credit']) ? (bool)$data['is_account_credit'] : null;
        $this->is_auto_renewal = isset($data['is_auto_renewal']) ? (bool)$data['is_auto_renewal'] : null;
        $this->is_public = isset($data['is_public']) ? (bool)$data['is_public'] : null;
        $this->k_class = isset($data['k_class']) ? (string)$data['k_class'] : null;
        $this->k_promotion = isset($data['k_promotion']) ? (string)$data['k_promotion'] : null;
        $this->k_reward_action = isset($data['k_reward_action']) ? (string)$data['k_reward_action'] : null;
        $this->k_reward_action_category = isset($data['k_reward_action_category']) ? (string)$data['k_reward_action_category'] : null;
        $this->k_service = isset($data['k_service']) ? (string)$data['k_service'] : null;
        $this->k_shop_product = isset($data['k_shop_product']) ? (string)$data['k_shop_product'] : null;
        $this->s_title = isset($data['s_title']) ? (string)$data['s_title'] : null;
    }
}
