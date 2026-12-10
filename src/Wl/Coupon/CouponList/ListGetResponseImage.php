<?php

namespace WlSdk\Wl\Coupon\CouponList;

class ListGetResponseImage
{
    /**
     * The height of the original image, in pixels.
     *
     * @var int|null
     */
    public ?int $i_height = null;

    /**
     * The width of the original image, in pixels.
     *
     * @var int|null
     */
    public ?int $i_width = null;

    /**
     * The URL of the original image.
     *
     * @var string|null
     */
    public ?string $url_view = null;

    public function __construct(array $data)
    {
        $this->i_height = isset($data['i_height']) ? (int)$data['i_height'] : null;
        $this->i_width = isset($data['i_width']) ? (int)$data['i_width'] : null;
        $this->url_view = isset($data['url_view']) ? (string)$data['url_view'] : null;
    }
}
