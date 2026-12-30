<?php

namespace WlSdk\Wl\Shop\Product\Edit;

/**
 * Response from GET
 */
class ProductEditGetResponse
{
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
     * @var ProductEditGetResponseProduct|null
     */
    public ?ProductEditGetResponseProduct $a_product = null;

    public function __construct(array $data)
    {
        $this->a_product = isset($data['a_product']) ? new ProductEditGetResponseProduct((array)$data['a_product']) : null;
    }
}
