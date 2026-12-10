<?php

namespace WlSdk\Wl\Coupon\CouponList;

/**
 * Response from GET
 */
class ListGetResponse
{
    /**
     * A list of gift cards. The keys in brackets are returned only when {@link
     * \WlSdk\Wl\Coupon\CouponList\ListEndpoint} is `true`: they
     * are the setup of the gift card. Every element has the following keys:
     *
     * @var ListGetResponseCoupon[]|null
     */
    public ?array $a_coupon = null;

    /**
     * The gift card images of the business. They belong to the business, not to one gift card: they are the
     * original images, in the order in which the Gift Cards page of the business shows them. An empty list when
     * {@link \WlSdk\Wl\Coupon\CouponList\ListEndpoint} is `false`. Every element has the following keys:
     *
     * @var ListGetResponseImage[]|null
     */
    public ?array $a_image = null;

    public function __construct(array $data)
    {
        $this->a_coupon = isset($data['a_coupon']) ? array_map(static fn ($item) => new ListGetResponseCoupon((array)$item), (array)$data['a_coupon']) : null;
        $this->a_image = isset($data['a_image']) ? array_map(static fn ($item) => new ListGetResponseImage((array)$item), (array)$data['a_image']) : null;
    }
}
