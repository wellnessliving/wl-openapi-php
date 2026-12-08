<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditGetResponseProductTag
{
    /**
     * Whether the category is the primary one.
     *
     * @var bool|null
     */
    public ?bool $is_primary = null;

    /**
     * The key of the revenue category.
     *
     * @var string|null
     */
    public ?string $k_tag = null;

    public function __construct(array $data)
    {
        $this->is_primary = isset($data['is_primary']) ? (bool)$data['is_primary'] : null;
        $this->k_tag = isset($data['k_tag']) ? (string)$data['k_tag'] : null;
    }
}
