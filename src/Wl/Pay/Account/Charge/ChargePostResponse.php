<?php

namespace WlSdk\Wl\Pay\Account\Charge;

/**
 * Response from POST
 */
class ChargePostResponse
{
    /**
     * Whether the refill waits for a payment by a Stripe bank account (EFT in Canada, ACH in the US) that the bank
     * has not confirmed yet.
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

    /**
     * The text that the refill waits for a payment by a Stripe bank account, with the clearing time of its method:
     * up to
     * five business days for the Canadian pre-authorized debit (EFT), up to four for the US bank debit (ACH).
     * Where the
     * bank account of the payment waits for the verification by micro-deposits, the text ends with what the client
     * has
     * to do about it (SAL-1538).
     *
     * Empty for a card, for the ACH of other processors and for a manual credit or debit.
     *
     * @var string|null
     */
    public ?string $text_wait_bank = null;

    public function __construct(array $data)
    {
        $this->is_wait_bank = isset($data['is_wait_bank']) ? (bool)$data['is_wait_bank'] : null;
        $this->k_purchase = isset($data['k_purchase']) ? (string)$data['k_purchase'] : null;
        $this->text_wait_bank = isset($data['text_wait_bank']) ? (string)$data['text_wait_bank'] : null;
    }
}
