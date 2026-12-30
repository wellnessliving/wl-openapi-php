<?php

namespace WlSdk\Wl\Coupon\Editor;

class CouponEditorGetResponseImage
{
    /**
     * The index of the image in its ID for the image upload control, `<k_coupon>-<index>`. It is not the place of
     * the
     * image in the order.
     *
     * @var int|null
     */
    public ?int $i_index = null;

    /**
     * The link of the image on the drive, for example `wl.coupon.image::123-0`.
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
