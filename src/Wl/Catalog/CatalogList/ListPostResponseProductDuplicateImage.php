<?php

namespace WlSdk\Wl\Catalog\CatalogList;

class ListPostResponseProductDuplicateImage
{
    /**
     * Height of the image in pixels.
     *
     * @var int|null
     */
    public ?int $i_height = null;

    /**
     * Width of the image in pixels.
     *
     * @var int|null
     */
    public ?int $i_width = null;

    /**
     * URL of the image.
     *
     * @var string|null
     */
    public ?string $s_url = null;

    public function __construct(array $data)
    {
        $this->i_height = isset($data['i_height']) ? (int)$data['i_height'] : null;
        $this->i_width = isset($data['i_width']) ? (int)$data['i_width'] : null;
        $this->s_url = isset($data['s_url']) ? (string)$data['s_url'] : null;
    }
}
