<?php

namespace WlSdk\Wl\Pay\Account\Charge;

/**
 * Response from POST
 */
class ChargePostResponse
{
    /**
     * Whether the refill waits for a payment by a Stripe bank account (EFT) that the bank has not confirmed yet.
     *
     * The client is told that the refill is pending: the bank can take several business days to confirm it.
     * Always `false` for a card, for the ACH of other processors and for a manual credit or debit.
     *
     * @var bool|null
     */
    public ?bool $is_wait_bank = null;

    /**
     * The ID of the purchase that was created during payment.
     * This value is only returned in cases where a purchase was created.
     * A new purchase is created when {@link \WlSdk\Thoth\WlPay\Account\Charge\Charge} equals {@link
     * \WlSdk\RsPayAccountChargeSid}.
     *
     * @var string|null
     */
    public ?string $k_purchase = null;

    public function __construct(array $data)
    {
        $this->is_wait_bank = isset($data['is_wait_bank']) ? (bool)$data['is_wait_bank'] : null;
        $this->k_purchase = isset($data['k_purchase']) ? (string)$data['k_purchase'] : null;
    }
}
