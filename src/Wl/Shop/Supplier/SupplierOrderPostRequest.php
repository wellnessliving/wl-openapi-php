<?php

namespace WlSdk\Wl\Shop\Supplier;

class SupplierOrderPostRequest
{
    /**
     * The key of the business that the suppliers belong to.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The keys of the suppliers that the person sees, in the order they made.
     *
     * The suppliers named here take the places that they hold in the order of the business among themselves: the
     * first of the list takes the first of these places, the second takes the second, and so on. The suppliers
     * that are
     * not named, such as the ones that a filter hides, keep their places. When the filter is off, the list shows
     * the
     * named suppliers in the order they were sent, among the others, who stand where they stood. A supplier that
     * has
     * no place yet gets one. A key can be named once. A list of at most one supplier changes nothing.
     *
     * Every item must have the form of a key: digits only, the first one not a zero.
     *
     * @var string[]|null
     */
    public ?array $a_shop_supplier = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'a_shop_supplier' => $this->a_shop_supplier,
            ],
            static fn ($v) => $v !== null
        );
    }
}
