<?php

namespace WlSdk\Wl\Pay\Transaction;

class DetailGetResponseLinked
{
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
     * Status of the transaction. One of {@link \WlSdk\RsPayTransactionStatusSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsPayTransactionStatusSid
     */
    public ?int $id_pay_transaction_status = null;

    /**
     * Key of the transaction.
     *
     * @var string|null
     */
    public ?string $k_pay_transaction = null;

    /**
     * Amount of the transaction.
     *
     * @var string|null
     */
    public ?string $m_amount = null;

    /**
     * The refunded amount. `0.00` if nothing was refunded.
     *
     * @var string|null
     */
    public ?string $m_amount_refunded = null;

    /**
     * The amount that remains after the refunds. `null` if the transaction is refunded in full or voided, and
     * the remaining amount is not known.
     *
     * @var string|null
     */
    public ?string $m_amount_rest = null;

    /**
     * The partial number of the card, as it is shown to the staff. Empty if the transaction has no card.
     *
     * @var string|null
     */
    public ?string $text_card = null;

    /**
     * Name of the payment method: the custom name of the business, or the title of the method.
     *
     * @var string|null
     */
    public ?string $text_pay_method = null;

    /**
     * Title of the status of the transaction.
     *
     * @var string|null
     */
    public ?string $text_status = null;

    public function __construct(array $data)
    {
        $this->dtl_date = isset($data['dtl_date']) ? (string)$data['dtl_date'] : null;
        $this->dtu_date = isset($data['dtu_date']) ? (string)$data['dtu_date'] : null;
        $this->id_pay_transaction_status = isset($data['id_pay_transaction_status']) ? (int)$data['id_pay_transaction_status'] : null;
        $this->k_pay_transaction = isset($data['k_pay_transaction']) ? (string)$data['k_pay_transaction'] : null;
        $this->m_amount = isset($data['m_amount']) ? (string)$data['m_amount'] : null;
        $this->m_amount_refunded = isset($data['m_amount_refunded']) ? (string)$data['m_amount_refunded'] : null;
        $this->m_amount_rest = isset($data['m_amount_rest']) ? (string)$data['m_amount_rest'] : null;
        $this->text_card = isset($data['text_card']) ? (string)$data['text_card'] : null;
        $this->text_pay_method = isset($data['text_pay_method']) ? (string)$data['text_pay_method'] : null;
        $this->text_status = isset($data['text_status']) ? (string)$data['text_status'] : null;
    }
}
