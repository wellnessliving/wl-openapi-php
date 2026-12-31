<?php

namespace WlSdk\Wl\Purchase\Item;

/**
 * Response from GET
 */
class PurchaseItemListGetResponse
{
    /**
     * Additional information. Uses only on desktop version.
     *
     * @var PurchaseItemListGetResponseAdditionalInfo|null
     */
    public ?PurchaseItemListGetResponseAdditionalInfo $a_additional_info = null;

    /**
     * Logo details array. Business logo:
     *
     * @var PurchaseItemListGetResponseLogo|null
     */
    public ?PurchaseItemListGetResponseLogo $a_logo = null;

    /**
     * List of purchase items:
     *
     * @var PurchaseItemListGetResponsePurchaseItem[]|null
     */
    public ?array $a_purchase_item = null;

    /**
     * Purchase date in business timezone.
     *
     * @var string|null
     */
    public ?string $dt_date_local = null;

    /**
     * Business ID.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Purchase currency.
     *
     * @var string|null
     */
    public ?string $k_currency = null;

    /**
     * Purchase location.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * Discount amount.
     *
     * If {@link \WlSdk\Wl\Purchase\Item\PurchaseItemList} is `false`, it is zero for a payment of a payment plan,
     * because the
     * subtotal of such a payment is given after the discount. The first payment taken at checkout is such a
     * payment
     * unless {@link \WlSdk\Wl\Purchase\Item\PurchaseItemList} is {@link
     * \WlSdk\Wl\Report\Filter\Purchase\AccrualCashSid}.
     *
     * @var string|null
     */
    public ?string $m_discount = null;

    /**
     * Subtotal amount.
     *
     * If {@link \WlSdk\Wl\Purchase\Item\PurchaseItemList} is `true`, it is the sum of the prices of all items
     * before the discount,
     * with the appointment tips.
     *
     * If {@link \WlSdk\Wl\Purchase\Item\PurchaseItemList} is `false`, it is the sum of the prices of the items
     * before the discount
     * and of the late payment fee. The appointment tips are in {@link
     * \WlSdk\Wl\Purchase\Item\PurchaseItemListGetResponse::$m_tip}, the surcharge is in
     * {@link \WlSdk\Wl\Purchase\Item\PurchaseItemListGetResponse::$m_surcharge}. For a payment of a payment plan
     * it is the share of this payment: its
     * amount without the surcharge, the tax and the tips. The first payment taken at checkout is such a payment
     * unless
     * {@link \WlSdk\Wl\Purchase\Item\PurchaseItemList} is {@link \WlSdk\Wl\Report\Filter\Purchase\AccrualCashSid}.
     *
     * @var string|null
     */
    public ?string $m_subtotal = null;

    /**
     * Surcharge amount.
     *
     * `null` - if purchase is made without surcharge and not is web.
     *
     * @var string|null
     */
    public ?string $m_surcharge = null;

    /**
     * Tax amount.
     *
     * If {@link \WlSdk\Wl\Purchase\Item\PurchaseItemList} is `false`, for a payment of a payment plan it is the
     * share of this
     * payment in the taxes of the plan. The first payment taken at checkout is such a payment unless
     * {@link \WlSdk\Wl\Purchase\Item\PurchaseItemList} is {@link \WlSdk\Wl\Report\Filter\Purchase\AccrualCashSid}.
     *
     * @var string|null
     */
    public ?string $m_tax = null;

    /**
     * Tips amount.
     *
     * If {@link \WlSdk\Wl\Purchase\Item\PurchaseItemList} is `true`, it has only the tip added to the purchase as
     * a whole.
     *
     * If {@link \WlSdk\Wl\Purchase\Item\PurchaseItemList} is `false`, it also has the tips purchased as items, the
     * appointment
     * tips. For a payment of a payment plan it is the share of this payment in the tip added to the purchase paid
     * by
     * the plan, and the tip added to this payment itself; an appointment tip paid by the plan stays in
     * {@link \WlSdk\Wl\Purchase\Item\PurchaseItemListGetResponse::$m_subtotal}. The first payment taken at
     * checkout is such a payment unless
     * {@link \WlSdk\Wl\Purchase\Item\PurchaseItemList} is {@link \WlSdk\Wl\Report\Filter\Purchase\AccrualCashSid}.
     *
     * @var string|null
     */
    public ?string $m_tip = null;

    /**
     * Total amount.
     *
     * If {@link \WlSdk\Wl\Purchase\Item\PurchaseItemList} is `false` and the first payment of a payment plan was
     * taken at checkout,
     * it is the amount of this payment with the surcharge, unless {@link \WlSdk\Wl\Purchase\Item\PurchaseItemList}
     * is
     * {@link \WlSdk\Wl\Report\Filter\Purchase\AccrualCashSid}.
     *
     * @var string|null
     */
    public ?string $m_total = null;

    /**
     * Human-readable description of payment method.
     *
     * @var string|null
     */
    public ?string $text_pay_method = null;

    /**
     * Purchase owner.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function __construct(array $data)
    {
        $this->a_additional_info = isset($data['a_additional_info']) ? new PurchaseItemListGetResponseAdditionalInfo((array)$data['a_additional_info']) : null;
        $this->a_logo = isset($data['a_logo']) ? new PurchaseItemListGetResponseLogo((array)$data['a_logo']) : null;
        $this->a_purchase_item = isset($data['a_purchase_item']) ? array_map(static fn ($item) => new PurchaseItemListGetResponsePurchaseItem((array)$item), (array)$data['a_purchase_item']) : null;
        $this->dt_date_local = isset($data['dt_date_local']) ? (string)$data['dt_date_local'] : null;
        $this->k_business = isset($data['k_business']) ? (string)$data['k_business'] : null;
        $this->k_currency = isset($data['k_currency']) ? (string)$data['k_currency'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->m_discount = isset($data['m_discount']) ? (string)$data['m_discount'] : null;
        $this->m_subtotal = isset($data['m_subtotal']) ? (string)$data['m_subtotal'] : null;
        $this->m_surcharge = isset($data['m_surcharge']) ? (string)$data['m_surcharge'] : null;
        $this->m_tax = isset($data['m_tax']) ? (string)$data['m_tax'] : null;
        $this->m_tip = isset($data['m_tip']) ? (string)$data['m_tip'] : null;
        $this->m_total = isset($data['m_total']) ? (string)$data['m_total'] : null;
        $this->text_pay_method = isset($data['text_pay_method']) ? (string)$data['text_pay_method'] : null;
        $this->uid = isset($data['uid']) ? (string)$data['uid'] : null;
    }
}
