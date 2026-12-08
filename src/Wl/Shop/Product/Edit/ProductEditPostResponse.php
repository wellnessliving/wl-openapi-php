<?php

namespace WlSdk\Wl\Shop\Product\Edit;

/**
 * Response from POST
 */
class ProductEditPostResponse
{
    /**
     * The packages from which the product was removed because the save switched it off. Empty when the product is
     * new, stays active or no package included it. Each element:
     *
     * @var ProductEditPostResponsePackageRemove[]|null
     */
    public ?array $a_package_remove = null;

    /**
     * The key of the saved product: the key of the new product when a product is created.
     *
     * @var string|null
     */
    public ?string $k_shop_product_save = null;

    public function __construct(array $data)
    {
        $this->a_package_remove = isset($data['a_package_remove']) ? array_map(static fn ($item) => new ProductEditPostResponsePackageRemove((array)$item), (array)$data['a_package_remove']) : null;
        $this->k_shop_product_save = isset($data['k_shop_product_save']) ? (string)$data['k_shop_product_save'] : null;
    }
}
