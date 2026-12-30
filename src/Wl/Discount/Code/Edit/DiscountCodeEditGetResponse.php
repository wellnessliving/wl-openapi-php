<?php

namespace WlSdk\Wl\Discount\Code\Edit;

/**
 * Response from GET
 */
class DiscountCodeEditGetResponse
{
    /**
     * List of components that are affected by this discount code.
     * Each element is an array containing:
     *
     * @var DiscountCodeEditGetResponseComponent[]|null
     */
    public ?array $a_component = null;

    /**
     * List of client types.
     *
     * `null` on an edit keeps the stored client types when {@link
     * \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$is_login_type} is not sent
     * either, and clears them when it is sent. `null` on a create gives no client types.
     *
     * @var string[]|null
     */
    public ?array $a_login_type = null;

    /**
     * List of client groups.
     *
     * `null` on an edit keeps the stored client groups when {@link
     * \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$is_login_type} is not sent
     * either, and clears them when it is sent. `null` on a create gives no client groups.
     *
     * @var string[]|null
     */
    public ?array $a_member_group = null;

    /**
     * Expiration date. `null` if discount code is never expires.
     *
     * When the date is not sent on an edit, the stored date is kept if
     * {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$id_duration_type} is not sent either, and
     * the date is empty otherwise. A create
     * without the date gives an empty date.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * Activation date.
     *
     * `null` on an edit keeps the stored date. `null` on a create leaves the date empty, which is refused.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * The first date of the service that the code applies to. Empty if it is not set.
     *
     * It limits the code only while {@link
     * \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$is_take_place_limit} is `true`, and is required
     * then.
     * The date stays stored when the limit is turned off. `null` on an edit keeps the stored date. `null` on a
     * create
     * leaves the date empty.
     *
     * @var string|null
     */
    public ?string $dl_take_place_from = null;

    /**
     * The last date of the service that the code applies to. Empty if it is not set.
     *
     * It limits the code only while {@link
     * \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$is_take_place_limit} is `true`, and is required
     * then,
     * not before {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$dl_take_place_from}. The date
     * stays stored when the limit is turned off.
     * `null` on an edit keeps the stored date. `null` on a create leaves the date empty.
     *
     * @var string|null
     */
    public ?string $dl_take_place_to = null;

    /**
     * Value of the percentage or fixed discount.
     *
     * `null` on an edit keeps the stored value, and is refused when {@link
     * \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$is_percent} changes
     * the kind of the discount. `null` on a create is `0.00`, which is refused.
     *
     * @var string|null
     */
    public ?string $f_value = null;

    /**
     * Count of payments that the discount applies to, for the choice "Discount a set number of payments".
     *
     * Set only together with {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$is_auto_renew} on
     * and
     * {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$is_first_payment} off, from
     * DiscountCodePaymentRule::COUNT_MIN to DiscountCodePaymentRule::COUNT_MAX; other values are
     * refused. `null` on an edit keeps the stored count when neither of the two flags is sent, and clears it
     * otherwise (the flags of any other choice come with no count). `null` on a create means that the code has
     * none.
     *
     * @var int|null
     */
    public ?int $i_discount_payment = null;

    /**
     * Count of calendar periods from `id_duration` before expiration.
     *
     * Required when {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$id_duration_type} is {@link
     * \WlSdk\RsDurationTypeSid}: `null` with
     * that type is refused. `null` on an edit keeps the stored count when
     * {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$id_duration_type} is not sent either, and
     * is `0` otherwise. `null` on a create is
     * `0`.
     *
     * @var int|null
     * @see \WlSdk\RsDurationTypeSid
     */
    public ?int $i_duration = null;

    /**
     * Maximum count of usage. Zero means unlimited usage.
     *
     * `null` on an edit keeps the stored count. `null` on a create is `0`.
     *
     * @var int|null
     */
    public ?int $i_limit = null;

    /**
     * Calendar periods for discount code duration from {@link \WlSdk\ADurationSid}. Zero if discount code is never
     * expires.
     *
     * Required when `id_duration_type` is the type of a duration of calendar periods: `null` with that type is
     * refused. `null` on an edit keeps the stored period when `id_duration_type` is not sent either, and is `0`
     * otherwise. `null` on a create is `0`.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_duration = null;

    /**
     * Type of the discount code duration from {@link \WlSdk\RsDurationTypeSid}.
     *
     * `null` on an edit keeps the stored type, and with it the stored `dl_end`, `i_duration` and `id_duration`
     * that
     * are not sent. `null` on a create is `0`.
     *
     * @var int|null
     * @see \WlSdk\RsDurationTypeSid
     */
    public ?int $id_duration_type = null;

    /**
     * `true` means discount code is active.
     * `false` means discount code is inactive.
     *
     * `null` on an edit keeps the stored value. `null` on a create is `false`.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * `true` means membership will auto-renew at discounted rate.
     * `false` means membership will auto-renew at full rate.
     *
     * `null` on an edit keeps the stored value. `null` on a create is `false`.
     *
     * @var bool|null
     */
    public ?bool $is_auto_renew = null;

    /**
     * `true` means discount code can reduce price of the gift cards.
     * `false` means discount code cannot reduce price of the gift cards.
     *
     * If {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$is_purchase_all} is `true` this fields
     * does not matter.
     *
     * `null` on an edit keeps the stored value. `null` on a create is `false`.
     *
     * @var bool|null
     */
    public ?bool $is_coupon = null;

    /**
     * `true` means discount code can be applied to first membership payment only.
     * `false` means discount code can be applied to all membership payments.
     *
     * `null` on an edit keeps the stored value. `null` on a create is `false`.
     *
     * @var bool|null
     */
    public ?bool $is_first_payment = null;

    /**
     * `true` means that only selected client types or groups can use this discount code.
     * `false` means that all client types and groups can use this discount code.
     *
     * `null` on an edit is `true` when {@link
     * \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$a_login_type} or
     * {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$a_member_group} is not empty, each list
     * being the stored one when it is not sent,
     * and `false` otherwise. `null` on a create is `false`.
     *
     * @var bool|null
     */
    public ?bool $is_login_type = null;

    /**
     * `true` if clients can use this discount code in online store,
     * `false` if discount code can be used only in point of sale.
     *
     * `null` on an edit keeps the stored value. `null` on a create is `false`.
     *
     * @var bool|null
     */
    public ?bool $is_online = null;

    /**
     * `true` means discount value is percent from the purchase amount.
     * `false` means discount value is fixed sum from the purchase amount.
     *
     * `null` on an edit keeps the stored kind. An edit that changes the kind without
     * {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$f_value} is refused. `null` on a create is
     * `false`.
     *
     * @var bool|null
     */
    public ?bool $is_percent = null;

    /**
     * `true` means discount can be applied to all products and purchase options.
     * `false` means discount can be applied only to the selected product and purchase options.
     *
     * `null` on an edit keeps the stored value. `null` on a create is `false`.
     *
     * @var bool|null
     */
    public ?bool $is_purchase_all = null;

    /**
     * `true` means the code applies only to a class, an event, an appointment or an asset booking whose date is
     * from
     * {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$dl_take_place_from} to {@link
     * \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$dl_take_place_to}.
     * `false` means the date of the service does not matter.
     *
     * `null` on an edit keeps the stored value. `null` on a create is `false`.
     *
     * @var bool|null
     */
    public ?bool $is_take_place_limit = null;

    /**
     * List of product and purchase options that are effected with this discount code.
     * Each element has the next format: `id_purchase_item`:`k_id`, where `id_purchase_item` -
     * one of {@link \WlSdk\RsPurchaseItemSid}, `k_id` is key of certain purchase item.
     *
     *
     * `null` on an edit keeps the stored components. `null` on a create gives no components.
     *
     * @var string|null
     */
    public ?string $s_component = null;

    /**
     * Discount code that can be used during purchase.
     * At most `CODE_LENGTH` characters.
     *
     * `null` on an edit keeps the stored code. `null` on a create leaves the code empty, which is refused.
     *
     * @var string|null
     */
    public ?string $text_code = null;

    /**
     * Description of the discount code.
     * At most `DESCRIPTION_LENGTH` characters.
     *
     * `null` on an edit keeps the stored description. `null` on a create gives an empty description.
     *
     * @var string|null
     */
    public ?string $text_description = null;

    /**
     * Name of the discount code.
     * At most `TITLE_LENGTH` characters.
     *
     * `null` on an edit keeps the stored name. `null` on a create leaves the name empty, which is refused.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->a_component = isset($data['a_component']) ? array_map(static fn ($item) => new DiscountCodeEditGetResponseComponent((array)$item), (array)$data['a_component']) : null;
        $this->a_login_type = isset($data['a_login_type']) ? (array)$data['a_login_type'] : null;
        $this->a_member_group = isset($data['a_member_group']) ? (array)$data['a_member_group'] : null;
        $this->dl_end = isset($data['dl_end']) ? (string)$data['dl_end'] : null;
        $this->dl_start = isset($data['dl_start']) ? (string)$data['dl_start'] : null;
        $this->dl_take_place_from = isset($data['dl_take_place_from']) ? (string)$data['dl_take_place_from'] : null;
        $this->dl_take_place_to = isset($data['dl_take_place_to']) ? (string)$data['dl_take_place_to'] : null;
        $this->f_value = isset($data['f_value']) ? (string)$data['f_value'] : null;
        $this->i_discount_payment = isset($data['i_discount_payment']) ? (int)$data['i_discount_payment'] : null;
        $this->i_duration = isset($data['i_duration']) ? (int)$data['i_duration'] : null;
        $this->i_limit = isset($data['i_limit']) ? (int)$data['i_limit'] : null;
        $this->id_duration = isset($data['id_duration']) ? (int)$data['id_duration'] : null;
        $this->id_duration_type = isset($data['id_duration_type']) ? (int)$data['id_duration_type'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->is_auto_renew = isset($data['is_auto_renew']) ? (bool)$data['is_auto_renew'] : null;
        $this->is_coupon = isset($data['is_coupon']) ? (bool)$data['is_coupon'] : null;
        $this->is_first_payment = isset($data['is_first_payment']) ? (bool)$data['is_first_payment'] : null;
        $this->is_login_type = isset($data['is_login_type']) ? (bool)$data['is_login_type'] : null;
        $this->is_online = isset($data['is_online']) ? (bool)$data['is_online'] : null;
        $this->is_percent = isset($data['is_percent']) ? (bool)$data['is_percent'] : null;
        $this->is_purchase_all = isset($data['is_purchase_all']) ? (bool)$data['is_purchase_all'] : null;
        $this->is_take_place_limit = isset($data['is_take_place_limit']) ? (bool)$data['is_take_place_limit'] : null;
        $this->s_component = isset($data['s_component']) ? (string)$data['s_component'] : null;
        $this->text_code = isset($data['text_code']) ? (string)$data['text_code'] : null;
        $this->text_description = isset($data['text_description']) ? (string)$data['text_description'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
