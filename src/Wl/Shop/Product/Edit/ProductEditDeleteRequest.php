<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditDeleteRequest
{
    /**
     * The key of the business of the product.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of the product.
     *
     * `null` for `get()` returns the values of a new product, and for
     * `post()` creates a new product. `delete()` requires the key.
     *
     * @var string|null
     */
    public ?string $k_shop_product = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_shop_product' => $this->k_shop_product,
            ],
            static fn ($v) => $v !== null
        );
    }
}
