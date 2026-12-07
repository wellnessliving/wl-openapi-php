<?php

namespace WlSdk\Wl\Pay\Transaction;

class DetailGetResponseProcess
{
    /**
     * Date and time of the event in the time zone of the business.
     *
     * @var string|null
     */
    public ?string $dtl_process = null;

    /**
     * Date and time of the event in UTC.
     *
     * @var string|null
     */
    public ?string $dtu_process = null;

    /**
     * The error of the event. One of {@link \WlSdk\Thoth\WlPay\PayExceptionSid} constants. `null` if the event
     * succeeded.
     *
     * @var int|null
     * @see \WlSdk\Thoth\WlPay\PayExceptionSid
     */
    public ?int $id_pay_exception = null;

    /**
     * How the money was refunded. One of {@link \WlSdk\RsPayRefundMethodSid} constants. `null` if the event is not
     * a refund.
     *
     * @var int|null
     * @see \WlSdk\RsPayRefundMethodSid
     */
    public ?int $id_pay_refund_method = null;

    /**
     * Type of the event. One of {@link \WlSdk\RsPayTransactionProcessSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsPayTransactionProcessSid
     */
    public ?int $id_pay_transaction_process = null;

    /**
     * Key of the event.
     *
     * @var string|null
     */
    public ?string $k_pay_transaction_process = null;

    /**
     * Amount of the event.
     *
     * @var string|null
     */
    public ?string $m_amount = null;

    /**
     * The text of the error: the text the payment processor gave, or the general text of the error. `null` if
     * the event succeeded.
     *
     * @var string|null
     */
    public ?string $text_pay_exception = null;

    /**
     * Title of the type of the event.
     *
     * @var string|null
     */
    public ?string $text_process = null;

    /**
     * Title of the way the money was refunded. `null` if the event is not a refund.
     *
     * @var string|null
     */
    public ?string $text_refund_method = null;

    /**
     * Key of the user who made the event. `null` if it is not known.
     *
     * @var string|null
     */
    public ?string $uid_actor = null;

    public function __construct(array $data)
    {
        $this->dtl_process = isset($data['dtl_process']) ? (string)$data['dtl_process'] : null;
        $this->dtu_process = isset($data['dtu_process']) ? (string)$data['dtu_process'] : null;
        $this->id_pay_exception = isset($data['id_pay_exception']) ? (int)$data['id_pay_exception'] : null;
        $this->id_pay_refund_method = isset($data['id_pay_refund_method']) ? (int)$data['id_pay_refund_method'] : null;
        $this->id_pay_transaction_process = isset($data['id_pay_transaction_process']) ? (int)$data['id_pay_transaction_process'] : null;
        $this->k_pay_transaction_process = isset($data['k_pay_transaction_process']) ? (string)$data['k_pay_transaction_process'] : null;
        $this->m_amount = isset($data['m_amount']) ? (string)$data['m_amount'] : null;
        $this->text_pay_exception = isset($data['text_pay_exception']) ? (string)$data['text_pay_exception'] : null;
        $this->text_process = isset($data['text_process']) ? (string)$data['text_process'] : null;
        $this->text_refund_method = isset($data['text_refund_method']) ? (string)$data['text_refund_method'] : null;
        $this->uid_actor = isset($data['uid_actor']) ? (string)$data['uid_actor'] : null;
    }
}
