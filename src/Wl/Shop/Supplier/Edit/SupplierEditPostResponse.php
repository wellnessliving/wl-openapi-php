<?php

namespace WlSdk\Wl\Shop\Supplier\Edit;

/**
 * Response from POST
 */
class SupplierEditPostResponse
{
    /**
     * The key of the supplier to read, to edit or to remove.
     *
     * `null` for `post()` creates a new supplier. `delete()` and
     * `get()` require the key.
     *
     * `post()` returns the key of the saved supplier in this field: the key of the new supplier
     * when a supplier is created.
     *
     * @var string|null
     */
    public ?string $k_shop_supplier = null;

    public function __construct(array $data)
    {
        $this->k_shop_supplier = isset($data['k_shop_supplier']) ? (string)$data['k_shop_supplier'] : null;
    }
}
