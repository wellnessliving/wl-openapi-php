<?php

namespace WlSdk\Wl\Coupon\Editor;

class CouponEditorGetResponseComponent
{
    /**
     * The discount for the item: an amount in the currency of the business, or percents when `is_percent` is
     * `true`.
     *
     * @var string|null
     */
    public ?string $f_discount = null;

    /**
     * How many of the item the Gift Card includes.
     *
     * @var int|null
     */
    public ?int $i_quantity = null;

    /**
     * The kind of the item. One of {@link \WlSdk\RsPurchaseItemSid} constants: an event
     * ({@link \WlSdk\RsPurchaseItemSid}), a product ({@link \WlSdk\RsPurchaseItemSid}) or a purchase
     * option ({@link \WlSdk\RsPurchaseItemSid}).
     *
     * @var int|null
     * @see \WlSdk\RsPurchaseItemSid
     */
    public ?int $id_purchase_item = null;

    /**
     * `true` if `f_discount` is in percents, `false` if it is an amount.
     *
     * @var bool|null
     */
    public ?bool $is_percent = null;

    /**
     * The key of the item: the key of the event, of the option of the product, or of the purchase option.
     *
     * @var string|null
     */
    public ?string $k_id = null;

    public function __construct(array $data)
    {
        $this->f_discount = isset($data['f_discount']) ? (string)$data['f_discount'] : null;
        $this->i_quantity = isset($data['i_quantity']) ? (int)$data['i_quantity'] : null;
        $this->id_purchase_item = isset($data['id_purchase_item']) ? (int)$data['id_purchase_item'] : null;
        $this->is_percent = isset($data['is_percent']) ? (bool)$data['is_percent'] : null;
        $this->k_id = isset($data['k_id']) ? (string)$data['k_id'] : null;
    }
}
