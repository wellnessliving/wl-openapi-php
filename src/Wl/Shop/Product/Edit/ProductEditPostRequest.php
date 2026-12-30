<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditPostRequest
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

    /**
     * The product.
     *
     * `get()` returns all the keys. `post()` takes the same keys, and every
     * key may be left out: a key that is not sent keeps the stored value of an edited product, and takes the value
     * that `get()` returns for a new product. So the result of `get()` may
     * be sent back with the changed keys only. A value that the user may not change is refused only when it
     * differs
     * from the stored one.
     *
     * @var array|null
     */
    public ?array $a_product = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_shop_product' => $this->k_shop_product,
            'a_product' => $this->a_product,
            ],
            static fn ($v) => $v !== null
        );
    }
}
