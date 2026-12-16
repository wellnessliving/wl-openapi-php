<?php

namespace WlSdk\Wl\Pay\Transaction;

class DetailGetResponseReference
{
    /**
     * Identifier of the payment intent at `stripe.com`. Not set if the processor is not `stripe.com`, or the
     * payment was made through a Checkout Session.
     *
     * @var string|null
     */
    public ?string $s_payment_intent = null;

    /**
     * Identifier of the transaction at the processor (Direct Connect or Cyber Source). Not set for other
     * processors.
     *
     * @var string|null
     */
    public ?string $s_transaction = null;

    /**
     * Identifier of the transaction at Nuvei. Not set for other processors.
     *
     * @var string|null
     */
    public ?string $s_transaction_id = null;

    public function __construct(array $data)
    {
        $this->s_payment_intent = isset($data['s_payment_intent']) ? (string)$data['s_payment_intent'] : null;
        $this->s_transaction = isset($data['s_transaction']) ? (string)$data['s_transaction'] : null;
        $this->s_transaction_id = isset($data['s_transaction_id']) ? (string)$data['s_transaction_id'] : null;
    }
}
