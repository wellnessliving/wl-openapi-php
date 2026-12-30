<?php

namespace WlSdk\Wl\Coupon\Editor;

class CouponEditorGetResponseRegionList
{
    /**
     * Key of the region.
     *
     * @var string|null
     */
    public ?string $k_franchise_region = null;

    /**
     * Title of the region, plain text.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->k_franchise_region = isset($data['k_franchise_region']) ? (string)$data['k_franchise_region'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
