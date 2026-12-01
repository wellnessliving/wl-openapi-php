<?php

namespace WlSdk\Wl\Shop\Supplier\Edit;

/**
 * Response from POST
 */
class SupplierEditPostResponse
{
    /**
     * The key of the saved supplier: the key of the new supplier when a supplier is created.
     *
     * @var string|null
     */
    public ?string $k_shop_supplier_save = null;

    public function __construct(array $data)
    {
        $this->k_shop_supplier_save = isset($data['k_shop_supplier_save']) ? (string)$data['k_shop_supplier_save'] : null;
    }
}
