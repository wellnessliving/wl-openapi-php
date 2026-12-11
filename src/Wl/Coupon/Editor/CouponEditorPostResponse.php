<?php

namespace WlSdk\Wl\Coupon\Editor;

/**
 * Response from POST
 */
class CouponEditorPostResponse
{
    /**
     * Key of the saved Gift Card: of the new one, or the same as {@link \WlSdk\Wl\Coupon\Editor\CouponEditor}.
     *
     * @var string|null
     */
    public ?string $k_coupon_save = null;

    public function __construct(array $data)
    {
        $this->k_coupon_save = isset($data['k_coupon_save']) ? (string)$data['k_coupon_save'] : null;
    }
}
