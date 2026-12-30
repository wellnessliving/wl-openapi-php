<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditDeleteResponseDeleteLinkService
{
    /**
     * The key of the appointment type.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    /**
     * The title of the appointment type, in the language of the request.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->k_service = isset($data['k_service']) ? (string)$data['k_service'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
