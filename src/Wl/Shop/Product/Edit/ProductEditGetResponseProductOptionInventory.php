<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditGetResponseProductOptionInventory
{
    /**
     * The number of items in stock. May be negative.
     *
     * @var int|null
     */
    public ?int $i_current = null;

    /**
     * The number of items in stock at which the option is to be reordered.
     *
     * @var int|null
     */
    public ?int $i_reorder = null;

    /**
     * The key of the location. `0` for the stock of a product that does not track the stock.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    public function __construct(array $data)
    {
        $this->i_current = isset($data['i_current']) ? (int)$data['i_current'] : null;
        $this->i_reorder = isset($data['i_reorder']) ? (int)$data['i_reorder'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
    }
}
