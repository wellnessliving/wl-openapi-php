<?php

namespace WlSdk\Wl\Pay\Bank\Card\Widget;

/**
 * Response from GET
 */
class WidgetSelectGetResponse
{
    /**
     * Keys of the saved bank cards of {@link \WlSdk\Thoth\WlPay\Bank\Card\Widget\WidgetSelect} for which the
     * payment form has to request a
     * challenge of 3-D Secure.
     *
     * A card is here when the bank is known to decline its payment unless the payer confirms it: the bank has
     * declined a payment with this card and asked for the confirmation, or the card was not saved by a payment of
     * the
     * payer that has passed 3-D Secure. For such a card the payment form asks the payer authentication of the
     * processor for a challenge. For NMI it is `challengeIndicator` = `04` of `createUI()`.
     *
     * Each element is `k_pay_bank` of an element of {@link \WlSdk\Thoth\WlPay\Bank\Card\Widget\WidgetSelect}.
     *
     * Empty array if no card needs a challenge.
     *
     * @var string[]|null
     */
    public ?array $a_pay_bank_challenge = null;

    /**
     * List of saved bank cards.
     *
     * @var WidgetSelectGetResponsePayCard|null
     */
    public ?WidgetSelectGetResponsePayCard $a_pay_card = null;

    public function __construct(array $data)
    {
        $this->a_pay_bank_challenge = isset($data['a_pay_bank_challenge']) ? (array)$data['a_pay_bank_challenge'] : null;
        $this->a_pay_card = isset($data['a_pay_card']) ? new WidgetSelectGetResponsePayCard((array)$data['a_pay_card']) : null;
    }
}
