<?php

namespace WlSdk\Wl\Coupon\Editor;

class CouponEditorGetResponseComponentList
{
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
     * `true` if the item is active, `false` if it is an inactive item of the Gift Card.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * The key of the item: the key of the event, of the option of the product, or of the purchase option.
     *
     * @var string|null
     */
    public ?string $k_id = null;

    /**
     * The price of one item in the currency of the business, for example `25.00`.
     *
     * @var string|null
     */
    public ?string $m_price = null;

    /**
     * The title of the item, plain text: an event has its dates in it.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->id_purchase_item = isset($data['id_purchase_item']) ? (int)$data['id_purchase_item'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->k_id = isset($data['k_id']) ? (string)$data['k_id'] : null;
        $this->m_price = isset($data['m_price']) ? (string)$data['m_price'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
