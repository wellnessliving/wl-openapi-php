<?php

namespace WlSdk\Wl\Coupon\CouponList;

class ListGetResponseCoupon
{
    /**
     * The amounts that a client chooses from when buying a gift card of the type
     * {@link \WlSdk\Wl\Coupon\TypeSid}, sorted by the amount, the smallest first. An empty list when the gift
     * card has no amounts. Every element has the following keys:
     *
     * @var ListGetResponseCouponAmount|null
     */
    public ?ListGetResponseCouponAmount $a_amount = null;

    /**
     * The items included in a gift card of the type {@link \WlSdk\Wl\Coupon\TypeSid}: the classes and events
     * first, then the products, then the purchase options. An empty list for a gift card of another type.
     * Every element has the following keys:
     *
     * @var ListGetResponseCouponComponent|null
     */
    public ?ListGetResponseCouponComponent $a_component = null;

    /**
     * The images from which a client chooses one when buying the gift card, in their order: the first one is
     * chosen by
     * default. They are the original images. An empty list when the gift card has no images. Every element has the
     * following keys:
     *
     * @var ListGetResponseCouponImage|null
     */
    public ?ListGetResponseCouponImage $a_image = null;

    /**
     * The keys of the client types that may buy the gift card when `id_restriction` is
     * {@link \WlSdk\Wl\Coupon\PurchaseRestrictionSid}.
     *
     * @var string[]|null
     */
    public ?array $a_login_type = null;

    /**
     * The keys of the client groups that may buy the gift card when `id_restriction` is
     * {@link \WlSdk\Wl\Coupon\PurchaseRestrictionSid}.
     *
     * @var string[]|null
     */
    public ?array $a_member_group = null;

    /**
     * The keys of the store categories of the gift card.
     *
     * @var string[]|null
     */
    public ?array $a_shop_category = null;

    /**
     * The local date when the gift card expires. `null` if the date is not set.
     *
     * @var string|null
     */
    public ?string $dl_expire = null;

    /**
     * The local date when the gift card starts. `null` if the date is not set.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * The number of the periods of `id_duration` during which the gift card is active.
     *
     * @var int|null
     */
    public ?int $i_duration = null;

    /**
     * How the start date of the gift card is set. One of {@link \WlSdk\Wl\Coupon\Edit\ActivationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Coupon\Edit\ActivationSid
     */
    public ?int $id_activation = null;

    /**
     * The period of `i_duration`. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_duration = null;

    /**
     * How the duration of the gift card is set. One of {@link \WlSdk\Wl\Coupon\Edit\DurationTypeSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Coupon\Edit\DurationTypeSid
     */
    public ?int $id_duration_type = null;

    /**
     * Who may buy the gift card. One of {@link \WlSdk\Wl\Coupon\PurchaseRestrictionSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Coupon\PurchaseRestrictionSid
     */
    public ?int $id_restriction = null;

    /**
     * The type of coupon. One of {@link \WlSdk\Wl\Coupon\TypeSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Coupon\TypeSid
     */
    public ?int $id_type = null;

    /**
     * `true` if the gift card is active, `false` if it is disabled.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * `true` if a client may enter a custom amount for the gift card, `false` if the amount is chosen from
     * `a_amount`.
     *
     * @var bool|null
     */
    public ?bool $is_custom = null;

    /**
     * `true` if clients may buy the gift card online, `false` if only staff members sell it.
     *
     * @var bool|null
     */
    public ?bool $is_online_sell = null;

    /**
     * The key of the business of the gift card.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The gift card key.
     *
     * @var string|null
     */
    public ?string $k_coupon = null;

    /**
     * The price of the gift card.
     *
     * @var string|null
     */
    public ?string $m_price = null;

    /**
     * The message to the recipient of the gift card. An empty string if it is not set.
     *
     * @var string|null
     */
    public ?string $text_advertisement = null;

    /**
     * The description of the gift card. An empty string if it is not set.
     *
     * @var string|null
     */
    public ?string $text_description = null;

    /**
     * The title of the gift card.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->a_amount = isset($data['a_amount']) ? new ListGetResponseCouponAmount((array)$data['a_amount']) : null;
        $this->a_component = isset($data['a_component']) ? new ListGetResponseCouponComponent((array)$data['a_component']) : null;
        $this->a_image = isset($data['a_image']) ? new ListGetResponseCouponImage((array)$data['a_image']) : null;
        $this->a_login_type = isset($data['a_login_type']) ? (array)$data['a_login_type'] : null;
        $this->a_member_group = isset($data['a_member_group']) ? (array)$data['a_member_group'] : null;
        $this->a_shop_category = isset($data['a_shop_category']) ? (array)$data['a_shop_category'] : null;
        $this->dl_expire = isset($data['dl_expire']) ? (string)$data['dl_expire'] : null;
        $this->dl_start = isset($data['dl_start']) ? (string)$data['dl_start'] : null;
        $this->i_duration = isset($data['i_duration']) ? (int)$data['i_duration'] : null;
        $this->id_activation = isset($data['id_activation']) ? (int)$data['id_activation'] : null;
        $this->id_duration = isset($data['id_duration']) ? (int)$data['id_duration'] : null;
        $this->id_duration_type = isset($data['id_duration_type']) ? (int)$data['id_duration_type'] : null;
        $this->id_restriction = isset($data['id_restriction']) ? (int)$data['id_restriction'] : null;
        $this->id_type = isset($data['id_type']) ? (int)$data['id_type'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->is_custom = isset($data['is_custom']) ? (bool)$data['is_custom'] : null;
        $this->is_online_sell = isset($data['is_online_sell']) ? (bool)$data['is_online_sell'] : null;
        $this->k_business = isset($data['k_business']) ? (string)$data['k_business'] : null;
        $this->k_coupon = isset($data['k_coupon']) ? (string)$data['k_coupon'] : null;
        $this->m_price = isset($data['m_price']) ? (string)$data['m_price'] : null;
        $this->text_advertisement = isset($data['text_advertisement']) ? (string)$data['text_advertisement'] : null;
        $this->text_description = isset($data['text_description']) ? (string)$data['text_description'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
