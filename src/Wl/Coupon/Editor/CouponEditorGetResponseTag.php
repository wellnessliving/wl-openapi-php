<?php

namespace WlSdk\Wl\Coupon\Editor;

class CouponEditorGetResponseTag
{
    /**
     * `true` if this is the primary revenue category of the Gift Card. At most one of them is primary.
     *
     * @var bool|null
     */
    public ?bool $is_primary = null;

    /**
     * Key of the revenue category.
     *
     * @var string|null
     */
    public ?string $k_tag = null;

    public function __construct(array $data)
    {
        $this->is_primary = isset($data['is_primary']) ? (bool)$data['is_primary'] : null;
        $this->k_tag = isset($data['k_tag']) ? (string)$data['k_tag'] : null;
    }
}
