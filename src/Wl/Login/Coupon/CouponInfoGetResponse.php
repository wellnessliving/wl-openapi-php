<?php

namespace WlSdk\Wl\Login\Coupon;

/**
 * Response from GET
 */
class CouponInfoGetResponse
{
    /**
     * The items that the gift card holds, for a Product Gift Card or a Quick Gift Card. Empty for a Dollar Gift
     * Card,
     * and the items that do not exist any more are not listed.
     *
     * Every element has the following structure:
     *
     * @var CouponInfoGetResponseItem[]|null
     */
    public ?array $a_item = null;

    /**
     * The payments of the business made with the gift card, from the oldest to the newest.
     *
     * Every element has the following structure:
     *
     * @var CouponInfoGetResponsePayment[]|null
     */
    public ?array $a_payment = null;

    /**
     * The uses of the gift card, from the first to the last. For a franchisee, the uses at every location of the
     * franchise; otherwise, the uses at the business.
     *
     * Every element has the following structure:
     *
     * @var CouponInfoGetResponseRedeem[]|null
     */
    public ?array $a_redeem = null;

    /**
     * The last day when the gift card can be used, a local date in the MySQL format. `null` if the gift card does
     * not expire.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * The first day when the gift card can be used, a local date in the MySQL format. `null` if the gift card can
     * be
     * used from the day it is sold.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * The date and time when the gift card was deactivated, in the time zone of the business, in the MySQL format.
     * `null` if the gift card was not deactivated.
     *
     * @var string|null
     */
    public ?string $dtl_deactivate = null;

    /**
     * The date and time when the gift card was sold, in the time zone of the business, in the MySQL format.
     *
     * @var string|null
     */
    public ?string $dtl_purchase = null;

    /**
     * The date and time when the gift card was redeemed completely, by the use that brought its balance to zero,
     * in
     * the time zone of the business, in the MySQL format. `null` if the gift card is not redeemed completely, or
     * if
     * this date is not recorded on the gift card. Every use of the gift card is in {@link
     * \WlSdk\Wl\Login\Coupon\CouponInfoGetResponse::$a_redeem}.
     *
     * @var string|null
     */
    public ?string $dtl_redeem = null;

    /**
     * Where the gift card was redeemed completely, by the use that brought its balance to zero. One of the
     * {@link \WlSdk\Wl\Login\Coupon\PointOfRedemptionSid} constants. `null` if the gift card is not redeemed
     * completely, or if this is not
     * recorded on the gift card.
     *
     * @var int|null
     * @see \WlSdk\Wl\Login\Coupon\PointOfRedemptionSid
     */
    public ?int $id_point_of_redemption = null;

    /**
     * The status of the gift card. One of the {@link \WlSdk\Wl\Report\Filter\GiftCard\Redemption\CouponStatusSid}
     * constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Report\Filter\GiftCard\Redemption\CouponStatusSid
     */
    public ?int $id_status = null;

    /**
     * The type of the gift card. One of the {@link \WlSdk\Wl\Coupon\TypeSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Coupon\TypeSid
     */
    public ?int $id_type = null;

    /**
     * `true` if the gift card is active; `false` if it is deactivated.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * `true` if the sale of the gift card is voided; `false` otherwise, also when the gift card was not sold in a
     * purchase.
     *
     * @var bool|null
     */
    public ?bool $is_void = null;

    /**
     * The key of the gift card in the setup of the business.
     *
     * @var string|null
     */
    public ?string $k_coupon = null;

    /**
     * The key of the currency of the gift card.
     *
     * @var string|null
     */
    public ?string $k_currency = null;

    /**
     * The key of the sold gift card.
     *
     *
     *
     * In the request, send either this key or {@link \WlSdk\Wl\Login\Coupon\CouponInfo}, not both; `null` to find
     * the gift card
     * by its number. The result always holds the key of the found gift card.
     *
     * @var string|null
     */
    public ?string $k_login_coupon = null;

    /**
     * The key of the purchase in which the gift card was sold. `null` if the gift card was not sold in a purchase.
     *
     * @var string|null
     */
    public ?string $k_purchase = null;

    /**
     * The balance of the gift card. `null` if the gift card holds no money.
     *
     * @var string|null
     */
    public ?string $m_amount = null;

    /**
     * The amount of the gift card when it was sold.
     *
     * @var string|null
     */
    public ?string $m_amount_initial = null;

    /**
     * The name of the recipient of the gift card. An empty string if it is not set.
     *
     * @var string|null
     */
    public ?string $text_recipient = null;

    /**
     * The title of the gift card.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    /**
     * The user who bought the gift card. `null` if it is not known, for example for a walk-in.
     *
     * @var string|null
     */
    public ?string $uid = null;

    /**
     * The user who deactivated the gift card. `null` if the gift card is not deactivated or this is not known.
     *
     * @var string|null
     */
    public ?string $uid_deactivate = null;

    /**
     * The client of the business who received the gift card, found by the email of the recipient. `null` if the
     * recipient has no email or is not a client of the business.
     *
     * @var string|null
     */
    public ?string $uid_recipient = null;

    public function __construct(array $data)
    {
        $this->a_item = isset($data['a_item']) ? array_map(static fn ($item) => new CouponInfoGetResponseItem((array)$item), (array)$data['a_item']) : null;
        $this->a_payment = isset($data['a_payment']) ? array_map(static fn ($item) => new CouponInfoGetResponsePayment((array)$item), (array)$data['a_payment']) : null;
        $this->a_redeem = isset($data['a_redeem']) ? array_map(static fn ($item) => new CouponInfoGetResponseRedeem((array)$item), (array)$data['a_redeem']) : null;
        $this->dl_end = isset($data['dl_end']) ? (string)$data['dl_end'] : null;
        $this->dl_start = isset($data['dl_start']) ? (string)$data['dl_start'] : null;
        $this->dtl_deactivate = isset($data['dtl_deactivate']) ? (string)$data['dtl_deactivate'] : null;
        $this->dtl_purchase = isset($data['dtl_purchase']) ? (string)$data['dtl_purchase'] : null;
        $this->dtl_redeem = isset($data['dtl_redeem']) ? (string)$data['dtl_redeem'] : null;
        $this->id_point_of_redemption = isset($data['id_point_of_redemption']) ? (int)$data['id_point_of_redemption'] : null;
        $this->id_status = isset($data['id_status']) ? (int)$data['id_status'] : null;
        $this->id_type = isset($data['id_type']) ? (int)$data['id_type'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->is_void = isset($data['is_void']) ? (bool)$data['is_void'] : null;
        $this->k_coupon = isset($data['k_coupon']) ? (string)$data['k_coupon'] : null;
        $this->k_currency = isset($data['k_currency']) ? (string)$data['k_currency'] : null;
        $this->k_login_coupon = isset($data['k_login_coupon']) ? (string)$data['k_login_coupon'] : null;
        $this->k_purchase = isset($data['k_purchase']) ? (string)$data['k_purchase'] : null;
        $this->m_amount = isset($data['m_amount']) ? (string)$data['m_amount'] : null;
        $this->m_amount_initial = isset($data['m_amount_initial']) ? (string)$data['m_amount_initial'] : null;
        $this->text_recipient = isset($data['text_recipient']) ? (string)$data['text_recipient'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
        $this->uid = isset($data['uid']) ? (string)$data['uid'] : null;
        $this->uid_deactivate = isset($data['uid_deactivate']) ? (string)$data['uid_deactivate'] : null;
        $this->uid_recipient = isset($data['uid_recipient']) ? (string)$data['uid_recipient'] : null;
    }
}
