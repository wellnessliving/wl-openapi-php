<?php

namespace WlSdk\Wl\Pay\Transaction;

/**
 * Response from GET
 */
class DetailGetResponse
{
    /**
     * The disputes of the transaction at `stripe.com` (chargebacks and inquiries), the oldest first. Empty if the
     * transaction has no dispute, or its payment processor is not `stripe.com`.
     *
     * Each element has the following structure:
     *
     * @var DetailGetResponseDispute[]|null
     */
    public ?array $a_dispute = null;

    /**
     * The other transactions of the same purchase, the oldest first. Empty if the transaction has no purchase, or
     * the purchase has no other transaction.
     *
     * Each element has the following structure:
     *
     * @var DetailGetResponseLinked[]|null
     */
    public ?array $a_linked = null;

    /**
     * The events of the transaction (the payment, the refunds, the voids), the oldest first.
     *
     * Each element has the following structure:
     *
     * @var DetailGetResponseProcess[]|null
     */
    public ?array $a_process = null;

    /**
     * The references of the transaction at the payment processor, to look it up in the dashboard of the processor.
     * Empty if the processor gives no reference that can be looked up, or the reference cannot be read.
     *
     * The structure:
     *
     * @var DetailGetResponseReference|null
     */
    public ?DetailGetResponseReference $a_reference = null;

    /**
     * Date and time of the transaction in the time zone of the business.
     *
     * @var string|null
     */
    public ?string $dtl_date = null;

    /**
     * Date and time of the transaction in UTC.
     *
     * @var string|null
     */
    public ?string $dtu_date = null;

    /**
     * Payment method of the transaction. One of {@link \WlSdk\RsPayMethodSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsPayMethodSid
     */
    public ?int $id_pay_method = null;

    /**
     * Payment processor of the transaction. One of {@link \WlSdk\Thoth\PayProcessor\PayProcessorSid} constants.
     *
     * `null` if the transaction was not made through a payment processor.
     *
     * @var int|null
     * @see \WlSdk\Thoth\PayProcessor\PayProcessorSid
     */
    public ?int $id_pay_processor = null;

    /**
     * Status of the transaction. One of {@link \WlSdk\RsPayTransactionStatusSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsPayTransactionStatusSid
     */
    public ?int $id_pay_transaction_status = null;

    /**
     * Key of the currency of the transaction.
     *
     * @var string|null
     */
    public ?string $k_currency = null;

    /**
     * Key of the transaction.
     *
     * @var string|null
     */
    public ?string $k_pay_transaction = null;

    /**
     * Key of the purchase of the transaction. `null` if the transaction belongs to no purchase.
     *
     * @var string|null
     */
    public ?string $k_purchase = null;

    /**
     * Amount of the transaction, the surcharge included.
     *
     * @var string|null
     */
    public ?string $m_amount = null;

    /**
     * The surcharge included in {@link \WlSdk\Thoth\WlPay\Transaction\Detail\Detail}. `0.00` if the transaction
     * has no surcharge.
     *
     * @var string|null
     */
    public ?string $m_surcharge = null;

    /**
     * The partial number of the card, as it is shown to the staff. Empty if the transaction has no card.
     *
     * @var string|null
     */
    public ?string $text_card = null;

    /**
     * Why the transaction was declined, or another hint about its status. Empty if there is nothing to explain.
     *
     * @var string|null
     */
    public ?string $text_decline_reason = null;

    /**
     * The note of the transaction. Empty if the transaction has no note.
     *
     * @var string|null
     */
    public ?string $text_info = null;

    /**
     * Name of the owner of the money: the title of the business, or the full name of the client.
     *
     * @var string|null
     */
    public ?string $text_owner_name = null;

    /**
     * Title of the payment method of the transaction.
     *
     * @var string|null
     */
    public ?string $text_pay_method = null;

    /**
     * The name of the payment method that the business gave it. Empty if the method has no such name.
     *
     * @var string|null
     */
    public ?string $text_pay_method_custom = null;

    /**
     * Title of the payment processor of the transaction. `null` if the transaction was not made through a payment
     * processor.
     *
     * @var string|null
     */
    public ?string $text_pay_processor = null;

    /**
     * Title of the status of the transaction.
     *
     * @var string|null
     */
    public ?string $text_status = null;

    /**
     * Why a surcharge was not applied to the transaction. Empty if a surcharge was applied, or the transaction is
     * not subject to the rule.
     *
     * @var string|null
     */
    public ?string $text_surcharge_suppress_reason = null;

    /**
     * Key of the user who owns the money of the transaction. `null` if the money is not of a user.
     *
     * @var string|null
     */
    public ?string $uid_money = null;

    public function __construct(array $data)
    {
        $this->a_dispute = isset($data['a_dispute']) ? array_map(static fn ($item) => new DetailGetResponseDispute((array)$item), (array)$data['a_dispute']) : null;
        $this->a_linked = isset($data['a_linked']) ? array_map(static fn ($item) => new DetailGetResponseLinked((array)$item), (array)$data['a_linked']) : null;
        $this->a_process = isset($data['a_process']) ? array_map(static fn ($item) => new DetailGetResponseProcess((array)$item), (array)$data['a_process']) : null;
        $this->a_reference = isset($data['a_reference']) ? new DetailGetResponseReference((array)$data['a_reference']) : null;
        $this->dtl_date = isset($data['dtl_date']) ? (string)$data['dtl_date'] : null;
        $this->dtu_date = isset($data['dtu_date']) ? (string)$data['dtu_date'] : null;
        $this->id_pay_method = isset($data['id_pay_method']) ? (int)$data['id_pay_method'] : null;
        $this->id_pay_processor = isset($data['id_pay_processor']) ? (int)$data['id_pay_processor'] : null;
        $this->id_pay_transaction_status = isset($data['id_pay_transaction_status']) ? (int)$data['id_pay_transaction_status'] : null;
        $this->k_currency = isset($data['k_currency']) ? (string)$data['k_currency'] : null;
        $this->k_pay_transaction = isset($data['k_pay_transaction']) ? (string)$data['k_pay_transaction'] : null;
        $this->k_purchase = isset($data['k_purchase']) ? (string)$data['k_purchase'] : null;
        $this->m_amount = isset($data['m_amount']) ? (string)$data['m_amount'] : null;
        $this->m_surcharge = isset($data['m_surcharge']) ? (string)$data['m_surcharge'] : null;
        $this->text_card = isset($data['text_card']) ? (string)$data['text_card'] : null;
        $this->text_decline_reason = isset($data['text_decline_reason']) ? (string)$data['text_decline_reason'] : null;
        $this->text_info = isset($data['text_info']) ? (string)$data['text_info'] : null;
        $this->text_owner_name = isset($data['text_owner_name']) ? (string)$data['text_owner_name'] : null;
        $this->text_pay_method = isset($data['text_pay_method']) ? (string)$data['text_pay_method'] : null;
        $this->text_pay_method_custom = isset($data['text_pay_method_custom']) ? (string)$data['text_pay_method_custom'] : null;
        $this->text_pay_processor = isset($data['text_pay_processor']) ? (string)$data['text_pay_processor'] : null;
        $this->text_status = isset($data['text_status']) ? (string)$data['text_status'] : null;
        $this->text_surcharge_suppress_reason = isset($data['text_surcharge_suppress_reason']) ? (string)$data['text_surcharge_suppress_reason'] : null;
        $this->uid_money = isset($data['uid_money']) ? (string)$data['uid_money'] : null;
    }
}
