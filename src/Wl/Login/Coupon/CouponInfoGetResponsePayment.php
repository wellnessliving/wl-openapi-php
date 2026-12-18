<?php

namespace WlSdk\Wl\Login\Coupon;

class CouponInfoGetResponsePayment
{
    /**
     * The date and time of the payment in the time zone of the business, in the MySQL format.
     *
     * @var string|null
     */
    public ?string $dtl_date = null;

    /**
     * The status of the payment. One of the {@link \WlSdk\Thoth\WlPay\Transaction\Status\PayTransactionStatusSid}
     * constants.
     *
     * @var int|null
     * @see \WlSdk\Thoth\WlPay\Transaction\Status\PayTransactionStatusSid
     */
    public ?int $id_pay_transaction_status = null;

    /**
     * The key of the payment.
     *
     * @var string|null
     */
    public ?string $k_pay_transaction = null;

    /**
     * The key of the purchase that is paid.
     * `null` if the payment pays no purchase.
     *
     * @var string|null
     */
    public ?string $k_purchase = null;

    /**
     * The amount of the payment.
     *
     * @var string|null
     */
    public ?string $m_amount = null;

    public function __construct(array $data)
    {
        $this->dtl_date = isset($data['dtl_date']) ? (string)$data['dtl_date'] : null;
        $this->id_pay_transaction_status = isset($data['id_pay_transaction_status']) ? (int)$data['id_pay_transaction_status'] : null;
        $this->k_pay_transaction = isset($data['k_pay_transaction']) ? (string)$data['k_pay_transaction'] : null;
        $this->k_purchase = isset($data['k_purchase']) ? (string)$data['k_purchase'] : null;
        $this->m_amount = isset($data['m_amount']) ? (string)$data['m_amount'] : null;
    }
}
