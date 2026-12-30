<?php

namespace WlSdk\Wl\Reward\Prize;

class PrizeWritePostResponsePrize
{
    /**
     * The count of the prize: the number of the visits of a free item, of the weeks or the months of a membership,
     * or the amount of a discount, which may have a fraction. `0` if it is not set.
     *
     * @var string|null
     */
    public ?string $f_count = null;

    /**
     * The points that a client spends to redeem the prize.
     *
     * @var int|null
     */
    public ?int $i_score = null;

    /**
     * The kind of a discount, one of {@link \WlSdk\RsCommissionTypeSid} constants. `null` if it is not set, which
     * a
     * discount takes for a flat amount.
     *
     * @var int|null
     * @see \WlSdk\RsCommissionTypeSid
     */
    public ?int $id_commission_type = null;

    /**
     * The unit of the count of a membership, one of {@link \WlSdk\ADurationSid} constants. `null` if it is not
     * set.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_duration = null;

    /**
     * The type of the prize, one of {@link \WlSdk\RsRewardPrizeSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsRewardPrizeSid
     */
    public ?int $id_reward_prize = null;

    /**
     * The kind of the items that a discount or a membership applies to, one of {@link \WlSdk\RsSaleSid} constants.
     * `null` for any item.
     *
     * @var int|null
     * @see \WlSdk\RsSaleSid
     */
    public ?int $id_sale = null;

    /**
     * The service of a free item, one of {@link \WlSdk\RsServiceSid} constants. `null` for any service.
     *
     * @var int|null
     * @see \WlSdk\RsServiceSid
     */
    public ?int $id_service = null;

    /**
     * The class of a free visit of a class. `null` for any class.
     *
     * @var string|null
     */
    public ?string $k_class = null;

    /**
     * The event of a free visit of an event. `null` for any event.
     *
     * @var string|null
     */
    public ?string $k_enrollment = null;

    /**
     * The purchase option that a discount or a membership applies to. `null` for any purchase option of the kind.
     *
     * @var string|null
     */
    public ?string $k_promotion = null;

    /**
     * The key of the prize.
     *
     * @var string|null
     */
    public ?string $k_reward_prize = null;

    /**
     * The appointment type of a free appointment. `null` for any appointment type.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    /**
     * The product of the store that a discount applies to. `null` for any product.
     *
     * @var string|null
     */
    public ?string $k_shop_product = null;

    /**
     * The description of the prize as plain text, the one that the clients see. An empty string for a membership
     * without a duration.
     *
     * @var string|null
     */
    public ?string $text_description = null;

    /**
     * The text of a custom prize. An empty string if it is not set.
     *
     * @var string|null
     */
    public ?string $text_prize = null;

    public function __construct(array $data)
    {
        $this->f_count = isset($data['f_count']) ? (string)$data['f_count'] : null;
        $this->i_score = isset($data['i_score']) ? (int)$data['i_score'] : null;
        $this->id_commission_type = isset($data['id_commission_type']) ? (int)$data['id_commission_type'] : null;
        $this->id_duration = isset($data['id_duration']) ? (int)$data['id_duration'] : null;
        $this->id_reward_prize = isset($data['id_reward_prize']) ? (int)$data['id_reward_prize'] : null;
        $this->id_sale = isset($data['id_sale']) ? (int)$data['id_sale'] : null;
        $this->id_service = isset($data['id_service']) ? (int)$data['id_service'] : null;
        $this->k_class = isset($data['k_class']) ? (string)$data['k_class'] : null;
        $this->k_enrollment = isset($data['k_enrollment']) ? (string)$data['k_enrollment'] : null;
        $this->k_promotion = isset($data['k_promotion']) ? (string)$data['k_promotion'] : null;
        $this->k_reward_prize = isset($data['k_reward_prize']) ? (string)$data['k_reward_prize'] : null;
        $this->k_service = isset($data['k_service']) ? (string)$data['k_service'] : null;
        $this->k_shop_product = isset($data['k_shop_product']) ? (string)$data['k_shop_product'] : null;
        $this->text_description = isset($data['text_description']) ? (string)$data['text_description'] : null;
        $this->text_prize = isset($data['text_prize']) ? (string)$data['text_prize'] : null;
    }
}
