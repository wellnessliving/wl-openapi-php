<?php

namespace WlSdk\Wl\Pay\Transaction;

class DetailGetResponseDispute
{
    /**
     * Date and time in UTC by which the evidence must be submitted. `null` if the dispute has no deadline.
     *
     * @var string|null
     */
    public ?string $dtu_due = null;

    /**
     * `true` if the dispute is an inquiry, which moves no money, `false` if it is a chargeback.
     *
     * @var bool|null
     */
    public ?bool $is_inquiry = null;

    /**
     * The disputed amount.
     *
     * @var string|null
     */
    public ?string $m_amount = null;

    /**
     * The fee of the dispute.
     *
     * @var string|null
     */
    public ?string $m_fee = null;

    /**
     * Identifier of the dispute at `stripe.com`. Example: `du_1MtJUT2eZvKYlo2CNaw2HvEv`.
     *
     * @var string|null
     */
    public ?string $text_dispute = null;

    /**
     * Reason of the dispute as `stripe.com` gives it. Example: `fraudulent`.
     *
     * @var string|null
     */
    public ?string $text_reason = null;

    /**
     * Status of the dispute as `stripe.com` gives it. Example: `needs_response`.
     *
     * @var string|null
     */
    public ?string $text_status = null;

    /**
     * Who submits the evidence, as `stripe.com` gives it. Example: `smart_disputes`. Empty if `stripe.com` has
     * not reported it.
     *
     * @var string|null
     */
    public ?string $text_submission = null;

    public function __construct(array $data)
    {
        $this->dtu_due = isset($data['dtu_due']) ? (string)$data['dtu_due'] : null;
        $this->is_inquiry = isset($data['is_inquiry']) ? (bool)$data['is_inquiry'] : null;
        $this->m_amount = isset($data['m_amount']) ? (string)$data['m_amount'] : null;
        $this->m_fee = isset($data['m_fee']) ? (string)$data['m_fee'] : null;
        $this->text_dispute = isset($data['text_dispute']) ? (string)$data['text_dispute'] : null;
        $this->text_reason = isset($data['text_reason']) ? (string)$data['text_reason'] : null;
        $this->text_status = isset($data['text_status']) ? (string)$data['text_status'] : null;
        $this->text_submission = isset($data['text_submission']) ? (string)$data['text_submission'] : null;
    }
}
