<?php

namespace WlSdk\Wl\Coupon\Editor;

/**
 * Response from POST
 */
class CouponEditorPostResponse
{
    /**
     * The errors of the images that could not be written after the Gift Card was saved, plain text. The Gift Card
     * is
     * saved anyway, as on the old page, and the page shows these errors. An empty list if every image is written.
     *
     * @var string[]|null
     */
    public ?array $a_image_error = null;

    /**
     * Key of the saved Gift Card: of the new one, or the same as {@link \WlSdk\Wl\Coupon\Editor\CouponEditor}.
     *
     * @var string|null
     */
    public ?string $k_coupon_save = null;

    public function __construct(array $data)
    {
        $this->a_image_error = isset($data['a_image_error']) ? (array)$data['a_image_error'] : null;
        $this->k_coupon_save = isset($data['k_coupon_save']) ? (string)$data['k_coupon_save'] : null;
    }
}
