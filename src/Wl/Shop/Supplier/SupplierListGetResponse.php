<?php

namespace WlSdk\Wl\Shop\Supplier;

/**
 * Response from GET
 */
class SupplierListGetResponse
{
    /**
     * The suppliers of the business that the status and the search let through. Each element is an array with the
     * following fields:
     *
     * The suppliers go in the stored order of the suppliers, the ones with no stored order after them, and then by
     * the
     * name, capitals ignored.
     *
     * @var SupplierListGetResponseSupplier[]|null
     */
    public ?array $a_supplier = null;

    public function __construct(array $data)
    {
        $this->a_supplier = isset($data['a_supplier']) ? array_map(static fn ($item) => new SupplierListGetResponseSupplier((array)$item), (array)$data['a_supplier']) : null;
    }
}
