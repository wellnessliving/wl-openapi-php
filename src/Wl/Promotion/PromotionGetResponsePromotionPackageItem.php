<?php

namespace WlSdk\Wl\Promotion;

class PromotionGetResponsePromotionPackageItem
{
    /**
     * The discount of the item within the package: an amount, or a percentage if `is_percent` is `true`.
     *
     * @var string|null
     */
    public ?string $f_discount = null;

    /**
     * The quantity of the item in the package.
     *
     * @var int|null
     */
    public ?int $i_quantity = null;

    /**
     * The kind of the item, one of {@link \WlSdk\RsPurchaseItemSid} constants:
     * {@link \WlSdk\RsPurchaseItemSid} for a Purchase Option, {@link \WlSdk\RsPurchaseItemSid} for
     * an event, {@link \WlSdk\RsPurchaseItemSid} for a product.
     *
     * @var int|null
     * @see \WlSdk\RsPurchaseItemSid
     */
    public ?int $id_purchase_item = null;

    /**
     * `true` if the Purchase Option is active, `false` if it is deactivated.
     * Present only for a Purchase Option (`id_purchase_item` is {@link \WlSdk\RsPurchaseItemSid}).
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * `true` if `f_discount` is a percentage, `false` if it is an amount.
     *
     * @var bool|null
     */
    public ?bool $is_percent = null;

    /**
     * The key of the item: of the Purchase Option, of the event or of the product option.
     *
     * @var string|null
     */
    public ?string $k_id = null;

    /**
     * The price of one item within the package, after the discount of the package.
     *
     * @var string|null
     */
    public ?string $m_price = null;

    /**
     * The title of the item. For a product, the title of the product followed by the title of its option in
     * parentheses.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->f_discount = isset($data['f_discount']) ? (string)$data['f_discount'] : null;
        $this->i_quantity = isset($data['i_quantity']) ? (int)$data['i_quantity'] : null;
        $this->id_purchase_item = isset($data['id_purchase_item']) ? (int)$data['id_purchase_item'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->is_percent = isset($data['is_percent']) ? (bool)$data['is_percent'] : null;
        $this->k_id = isset($data['k_id']) ? (string)$data['k_id'] : null;
        $this->m_price = isset($data['m_price']) ? (string)$data['m_price'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
