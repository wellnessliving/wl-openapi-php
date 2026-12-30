<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditDeleteResponseDeleteLinkClass
{
    /**
     * The key of the class.
     *
     * @var string|null
     */
    public ?string $k_class = null;

    /**
     * The title of the class, in the language of the request.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->k_class = isset($data['k_class']) ? (string)$data['k_class'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
