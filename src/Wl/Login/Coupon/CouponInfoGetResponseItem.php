<?php

namespace WlSdk\Wl\Login\Coupon;

class CouponInfoGetResponseItem
{
    /**
     * How many of the item the gift card holds.
     *
     * @var int|null
     */
    public ?int $i_count = null;

    /**
     * The type of the item. One of the {@link \WlSdk\RsPurchaseItemSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsPurchaseItemSid
     */
    public ?int $id_purchase_item = null;

    /**
     * The key of the item in the table of its type.
     *
     * @var string|null
     */
    public ?string $k_id = null;

    /**
     * The title of the item.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->i_count = isset($data['i_count']) ? (int)$data['i_count'] : null;
        $this->id_purchase_item = isset($data['id_purchase_item']) ? (int)$data['id_purchase_item'] : null;
        $this->k_id = isset($data['k_id']) ? (string)$data['k_id'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
