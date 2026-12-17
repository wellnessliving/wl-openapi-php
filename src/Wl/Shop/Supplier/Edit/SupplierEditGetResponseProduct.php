<?php

namespace WlSdk\Wl\Shop\Supplier\Edit;

class SupplierEditGetResponseProduct
{
    /**
     * The key of the product.
     *
     * @var string|null
     */
    public ?string $k_shop_product = null;

    /**
     * The title of the product, in the language of the request.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    /**
     * The URL of the page of the product.
     *
     * @var string|null
     */
    public ?string $url_view = null;

    public function __construct(array $data)
    {
        $this->k_shop_product = isset($data['k_shop_product']) ? (string)$data['k_shop_product'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
        $this->url_view = isset($data['url_view']) ? (string)$data['url_view'] : null;
    }
}
