<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditDeleteResponseDeleteLinkResource
{
    /**
     * The key of the asset.
     *
     * @var string|null
     */
    public ?string $k_resource = null;

    /**
     * The title of the asset, in the language of the request.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->k_resource = isset($data['k_resource']) ? (string)$data['k_resource'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
