<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditDeleteResponseDeleteLinkPurchaseBatch
{
    /**
     * The key of the bulk billing batch.
     *
     * @var string|null
     */
    public ?string $k_purchase_batch = null;

    public function __construct(array $data)
    {
        $this->k_purchase_batch = isset($data['k_purchase_batch']) ? (string)$data['k_purchase_batch'] : null;
    }
}
