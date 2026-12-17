<?php

namespace WlSdk\Wl\Shop\Supplier\Edit;

class SupplierEditDeleteRequest
{
    /**
     * The key of the business that the supplier belongs to.
     *
     * @var string|null
     */
    public ?string $k_business = null;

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

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_shop_supplier' => $this->k_shop_supplier,
            ],
            static fn ($v) => $v !== null
        );
    }
}
