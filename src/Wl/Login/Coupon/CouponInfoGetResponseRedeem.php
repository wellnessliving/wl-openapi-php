<?php

namespace WlSdk\Wl\Login\Coupon;

class CouponInfoGetResponseRedeem
{
    /**
     * The date and time of the use in the time zone of the business, in the MySQL format.
     *
     * @var string|null
     */
    public ?string $dtl_redeem = null;

    /**
     * Where the gift card was used. One of the {@link \WlSdk\Wl\Login\Coupon\PointOfRedemptionSid} constants.
     * `null` if it is not known.
     *
     * @var int|null
     * @see \WlSdk\Wl\Login\Coupon\PointOfRedemptionSid
     */
    public ?int $id_point = null;

    /**
     * The business where the gift card was used.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The amount used.
     *
     * @var string|null
     */
    public ?string $m_amount = null;

    /**
     * The user who used the gift card.  `null` if it
     * is not known.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function __construct(array $data)
    {
        $this->dtl_redeem = isset($data['dtl_redeem']) ? (string)$data['dtl_redeem'] : null;
        $this->id_point = isset($data['id_point']) ? (int)$data['id_point'] : null;
        $this->k_business = isset($data['k_business']) ? (string)$data['k_business'] : null;
        $this->m_amount = isset($data['m_amount']) ? (string)$data['m_amount'] : null;
        $this->uid = isset($data['uid']) ? (string)$data['uid'] : null;
    }
}
