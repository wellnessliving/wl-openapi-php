<?php

namespace WlSdk\Wl\Login\Coupon;

class CouponInfoGetRequest
{
    /**
     * The key of the business.
     *
     * @var string|null
     */
    public ?string $k_business = null;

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
     * The number of the gift card. At most 20 bytes.
     *
     * Send either this number or {@link \WlSdk\Wl\Login\Coupon\CouponInfoGetResponse::$k_login_coupon}, not both.
     *
     * @var string|null
     */
    public ?string $s_code = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_login_coupon' => $this->k_login_coupon,
            's_code' => $this->s_code,
            ],
            static fn ($v) => $v !== null
        );
    }
}
