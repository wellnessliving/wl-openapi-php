<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditDeleteResponseDeleteLinkCoupon
{
    /**
     * The key of the gift card.
     *
     * @var string|null
     */
    public ?string $k_coupon = null;

    /**
     * The title of the gift card, in the language of the request.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->k_coupon = isset($data['k_coupon']) ? (string)$data['k_coupon'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
