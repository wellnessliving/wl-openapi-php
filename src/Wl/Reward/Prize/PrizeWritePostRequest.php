<?php

namespace WlSdk\Wl\Reward\Prize;

class PrizeWritePostRequest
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

    /**
     * The count of the prize, or the amount of a discount.
     *
     * A whole number from 1 to 65535: the number of the visits of a free item, or of the weeks or the months of a
     * membership. For a discount, the amount of the discount, flat or in percent by `id_commission_type`, from 1
     * to
     * 65535 with at most 2 digits after the point. A custom prize does not take it.
     *
     * `null` keeps the saved value; a new prize gets `1`.
     *
     * @var string|null
     */
    public ?string $f_count = null;

    /**
     * The points that a client spends to redeem the prize, at least 1.
     *
     * Every type of the prizes takes it. `null` keeps the saved value; a new prize gets `100`.
     *
     * @var int|null
     */
    public ?int $i_score = null;

    /**
     * The kind of a discount: a flat amount or a percent.
     *
     * Only a discount takes it. `null` keeps the saved value; a discount without it is a flat amount.
     *
     * @var int|null
     * @see \WlSdk\RsCommissionTypeSid
     */
    public ?int $id_commission_type = null;

    /**
     * The unit of the count of a membership: a week or a month.
     *
     * Only a membership takes it. `null` keeps the saved value.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_duration = null;

    /**
     * The kind of the items that a discount or a membership applies to.
     *
     * `0` for any item. Otherwise one of the kinds that the business offers: a class pass or a membership, a
     * package,
     * an appointment pass or a membership when the appointments are turned on in the business, a video pass when
     * the
     * business has the video, and a product of the store for a discount alone. Only a discount and a membership
     * take
     * it. A changed kind removes the saved `k_promotion`.
     *
     * `null` keeps the saved value.
     *
     * @var int|null
     * @see \WlSdk\RsSaleSid
     */
    public ?int $id_sale = null;

    /**
     * The service of a free item.
     *
     * `0` for any service. Otherwise one of the services that are turned on in the business: the appointments, the
     * classes or the events. Only a free item takes it.
     *
     * `null` keeps the saved value.
     *
     * @var int|null
     * @see \WlSdk\RsServiceSid
     */
    public ?int $id_service = null;

    /**
     * The class of a free visit of a class.
     *
     * A class of the business that is not removed; `id_service` of the prize is the classes. An empty string for
     * any
     * class. Only a free item takes it.
     *
     * `null` keeps the saved value.
     *
     * @var string|null
     */
    public ?string $k_class = null;

    /**
     * The event of a free visit of an event.
     *
     * An event of the business that is not removed; `id_service` of the prize is the events. An empty string for
     * any
     * event. Only a free item takes it.
     *
     * `null` keeps the saved value.
     *
     * @var string|null
     */
    public ?string $k_enrollment = null;

    /**
     * The purchase option that a discount or a membership applies to.
     *
     * A purchase option of the business; `id_sale` of the prize is a pass, a membership or a package. An empty
     * string
     * for any purchase option of the kind. Only a discount and a membership take it.
     *
     * `null` keeps the saved value, unless `id_sale` is changed.
     *
     * @var string|null
     */
    public ?string $k_promotion = null;

    /**
     * The appointment type of a free appointment.
     *
     * An appointment type of the business; `id_service` of the prize is the appointments. An empty string for any
     * appointment type. Only a free item takes it.
     *
     * `null` keeps the saved value.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    /**
     * The product of the store that a discount applies to.
     *
     * A product of the business; `id_sale` of the prize is the products. An empty string for any product. Only a
     * discount takes it.
     *
     * `null` keeps the saved value.
     *
     * @var string|null
     */
    public ?string $k_shop_product = null;

    /**
     * The text of a custom prize, at most 1024 bytes in UTF-8.
     *
     * The spaces around it are removed. An empty string removes the text. Only a custom prize takes it.
     *
     * `null` keeps the saved value.
     *
     * @var string|null
     */
    public ?string $text_prize = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_reward_prize' => $this->id_reward_prize,
            'k_business' => $this->k_business,
            'k_reward_prize' => $this->k_reward_prize,
            'f_count' => $this->f_count,
            'i_score' => $this->i_score,
            'id_commission_type' => $this->id_commission_type,
            'id_duration' => $this->id_duration,
            'id_sale' => $this->id_sale,
            'id_service' => $this->id_service,
            'k_class' => $this->k_class,
            'k_enrollment' => $this->k_enrollment,
            'k_promotion' => $this->k_promotion,
            'k_service' => $this->k_service,
            'k_shop_product' => $this->k_shop_product,
            'text_prize' => $this->text_prize,
            ],
            static fn ($v) => $v !== null
        );
    }
}
