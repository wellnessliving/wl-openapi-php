<?php

namespace WlSdk\Wl\Coupon\CouponList;

class ListGetResponseCouponAmount
{
    /**
     * The key of the amount.
     *
     * @var string|null
     */
    public ?string $k_coupon_amount = null;

    /**
     * The amount.
     *
     * @var string|null
     */
    public ?string $m_amount = null;

    public function __construct(array $data)
    {
        $this->k_coupon_amount = isset($data['k_coupon_amount']) ? (string)$data['k_coupon_amount'] : null;
        $this->m_amount = isset($data['m_amount']) ? (string)$data['m_amount'] : null;
    }
}
