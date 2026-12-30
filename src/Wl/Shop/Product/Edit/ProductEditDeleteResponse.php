<?php

namespace WlSdk\Wl\Shop\Product\Edit;

/**
 * Response from DELETE
 */
class ProductEditDeleteResponse
{
    /**
     * The links of the deleted product that were removed together with it. A kind of links that the product did
     * not
     * have is absent:
     *
     * @var ProductEditDeleteResponseDeleteLink|null
     */
    public ?ProductEditDeleteResponseDeleteLink $a_delete_link = null;

    public function __construct(array $data)
    {
        $this->a_delete_link = isset($data['a_delete_link']) ? new ProductEditDeleteResponseDeleteLink((array)$data['a_delete_link']) : null;
    }
}
