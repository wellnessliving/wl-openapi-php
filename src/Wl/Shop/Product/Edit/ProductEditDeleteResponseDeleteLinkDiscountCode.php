<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditDeleteResponseDeleteLinkDiscountCode
{
    /**
     * The key of the discount code.
     *
     * @var string|null
     */
    public ?string $k_discount_code = null;

    /**
     * The title of the discount code, in the language of the request.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->k_discount_code = isset($data['k_discount_code']) ? (string)$data['k_discount_code'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
