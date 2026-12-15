<?php

namespace WlSdk\Wl\Purchase\Receipt;

/**
 * Response from GET
 */
class PurchaseReceiptGetResponse
{
    /**
     * Information about the account balance for a user's account after payment for the purchase. Every element has
     * the following keys:
     *
     * @var PurchaseReceiptGetResponseAccountRest|null
     */
    public ?PurchaseReceiptGetResponseAccountRest $a_account_rest = null;

    /**
     * Information about the business.
     *
     * @var PurchaseReceiptGetResponseBusiness|null
     */
    public ?PurchaseReceiptGetResponseBusiness $a_business = null;

    /**
     * Payment transaction information. Every element has the following keys:
     *
     * @var PurchaseReceiptGetResponseCard|null
     */
    public ?PurchaseReceiptGetResponseCard $a_card = null;

    /**
     * Information about the customer.
     *
     * @var PurchaseReceiptGetResponseCustomer|null
     */
    public ?PurchaseReceiptGetResponseCustomer $a_customer = null;

    /**
     * A list of payment methods for the current purchase. Every element has the following keys:
     *
     * @var PurchaseReceiptGetResponsePayMethod|null
     */
    public ?PurchaseReceiptGetResponsePayMethod $a_pay_method = null;

    /**
     * Information about the payor (money owner) of the purchase. Empty when the money owner is the client.
     *
     * @var PurchaseReceiptGetResponsePayor|null
     */
    public ?PurchaseReceiptGetResponsePayor $a_payor = null;

    /**
     * Complete information about price information for the purchase.
     *
     * @var PurchaseReceiptGetResponsePrice|null
     */
    public ?PurchaseReceiptGetResponsePrice $a_price = null;

    /**
     * The details of the purchase that belong to the whole purchase and not to one purchase item. The links work
     * without a login and do not expire, but the receipt is given to a guest only while
     * {@link \WlSdk\Wl\Purchase\Receipt\PurchaseReceipt} is valid, so a client keeps the links it got. Has the
     * following keys:
     *
     * @var PurchaseReceiptGetResponsePurchaseDetail|null
     */
    public ?PurchaseReceiptGetResponsePurchaseDetail $a_purchase_detail = null;

    /**
     * A list of purchase items. Every element has the following keys:
     *
     * @var PurchaseReceiptGetResponsePurchaseItem[]|null
     */
    public ?array $a_purchase_item = null;

    /**
     * The local date of the purchase in MySQL format.
     *
     * @var string|null
     */
    public ?string $dtl_purchase = null;

    /**
     * Determines whether the payment contained a signature.
     *
     * @var bool|null
     */
    public ?bool $has_signature = null;

    /**
     * HTML representation of the purchase receipt.
     *
     * @var string|null
     */
    public ?string $html_receipt = null;

    /**
     * Whether the payment of the purchase is a bank payment that the bank has not confirmed yet.
     *
     * `true` if the purchase is paid by a bank transfer (EFT) that waits for the confirmation of the bank, which
     * can
     * take up to 5 business days, or by a US bank debit (ACH) of Stripe, up to 4 business days. The money is not
     * collected yet, so the receipt is not a proof of payment: a client
     * that draws the receipt by itself from the properties of this API shows a note about it. The same note is
     * already
     * at the top of {@link \WlSdk\Wl\Purchase\Receipt\PurchaseReceiptGetResponse::$html_receipt}. `false` for
     * every other purchase.
     *
     * @var bool|null
     */
    public ?bool $is_wait_bank = null;

    /**
     * The normalized purchase ID.
     *
     * @var string|null
     */
    public ?string $text_purchase_id = null;

    /**
     * The receipt text set in the store settings.
     *
     * @var string|null
     */
    public ?string $text_receipt = null;

    /**
     * The key of the payor (money owner) of the purchase. Primary key in  table.
     *
     * Empty when the money owner is the client (the normal case).
     *
     * @var string|null
     */
    public ?string $uid_payor = null;

    /**
     * The URL for printing on a normal printer.
     *
     * @var string|null
     */
    public ?string $url_print = null;

    /**
     * The URL for printing on a receipt printer.
     *
     * @var string|null
     */
    public ?string $url_print_receipt = null;

    public function __construct(array $data)
    {
        $this->a_account_rest = isset($data['a_account_rest']) ? new PurchaseReceiptGetResponseAccountRest((array)$data['a_account_rest']) : null;
        $this->a_business = isset($data['a_business']) ? new PurchaseReceiptGetResponseBusiness((array)$data['a_business']) : null;
        $this->a_card = isset($data['a_card']) ? new PurchaseReceiptGetResponseCard((array)$data['a_card']) : null;
        $this->a_customer = isset($data['a_customer']) ? new PurchaseReceiptGetResponseCustomer((array)$data['a_customer']) : null;
        $this->a_pay_method = isset($data['a_pay_method']) ? new PurchaseReceiptGetResponsePayMethod((array)$data['a_pay_method']) : null;
        $this->a_payor = isset($data['a_payor']) ? new PurchaseReceiptGetResponsePayor((array)$data['a_payor']) : null;
        $this->a_price = isset($data['a_price']) ? new PurchaseReceiptGetResponsePrice((array)$data['a_price']) : null;
        $this->a_purchase_detail = isset($data['a_purchase_detail']) ? new PurchaseReceiptGetResponsePurchaseDetail((array)$data['a_purchase_detail']) : null;
        $this->a_purchase_item = isset($data['a_purchase_item']) ? array_map(static fn ($item) => new PurchaseReceiptGetResponsePurchaseItem((array)$item), (array)$data['a_purchase_item']) : null;
        $this->dtl_purchase = isset($data['dtl_purchase']) ? (string)$data['dtl_purchase'] : null;
        $this->has_signature = isset($data['has_signature']) ? (bool)$data['has_signature'] : null;
        $this->html_receipt = isset($data['html_receipt']) ? (string)$data['html_receipt'] : null;
        $this->is_wait_bank = isset($data['is_wait_bank']) ? (bool)$data['is_wait_bank'] : null;
        $this->text_purchase_id = isset($data['text_purchase_id']) ? (string)$data['text_purchase_id'] : null;
        $this->text_receipt = isset($data['text_receipt']) ? (string)$data['text_receipt'] : null;
        $this->uid_payor = isset($data['uid_payor']) ? (string)$data['uid_payor'] : null;
        $this->url_print = isset($data['url_print']) ? (string)$data['url_print'] : null;
        $this->url_print_receipt = isset($data['url_print_receipt']) ? (string)$data['url_print_receipt'] : null;
    }
}
