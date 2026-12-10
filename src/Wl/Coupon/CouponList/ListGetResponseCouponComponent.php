<?php

namespace WlSdk\Wl\Coupon\CouponList;

class ListGetResponseCouponComponent
{
    /**
     * The discount on the item: a percent when `is_percent` is `true`, an amount of money otherwise.
     *
     * @var string|null
     */
    public ?string $f_discount = null;

    /**
     * The quantity of the item in the gift card.
     *
     * @var int|null
     */
    public ?int $i_quantity = null;

    /**
     * The type of the item. One of {@link \WlSdk\RsPurchaseItemSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsPurchaseItemSid
     */
    public ?int $id_purchase_item = null;

    /**
     * `true` if `f_discount` is a percent, `false` if it is an amount of money.
     *
     * @var bool|null
     */
    public ?bool $is_percent = null;

    /**
     * The key of the item: of the class or the event, of the product option, or of the purchase option,
     * depending on `id_purchase_item`.
     *
     * @var string|null
     */
    public ?string $k_id = null;

    /**
     * The title of the item, as the store shows it.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->f_discount = isset($data['f_discount']) ? (string)$data['f_discount'] : null;
        $this->i_quantity = isset($data['i_quantity']) ? (int)$data['i_quantity'] : null;
        $this->id_purchase_item = isset($data['id_purchase_item']) ? (int)$data['id_purchase_item'] : null;
        $this->is_percent = isset($data['is_percent']) ? (bool)$data['is_percent'] : null;
        $this->k_id = isset($data['k_id']) ? (string)$data['k_id'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
