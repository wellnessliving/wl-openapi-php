<?php

namespace WlSdk\Wl\Coupon\Editor;

class CouponEditorGetResponseImage
{
    /**
     * The place of the image in the gallery, from `0`. The places may have gaps.
     *
     * @var int|null
     */
    public ?int $i_index = null;

    /**
     * The link of the image on the drive, which the image upload control of the page takes, for example
     * `rs.coupon.image.list::123-0`.
     *
     * @var string|null
     */
    public ?string $s_link = null;

    /**
     * The URL of the thumbnail of the image.
     *
     * @var string|null
     */
    public ?string $url_thumbnail = null;

    public function __construct(array $data)
    {
        $this->i_index = isset($data['i_index']) ? (int)$data['i_index'] : null;
        $this->s_link = isset($data['s_link']) ? (string)$data['s_link'] : null;
        $this->url_thumbnail = isset($data['url_thumbnail']) ? (string)$data['url_thumbnail'] : null;
    }
}
