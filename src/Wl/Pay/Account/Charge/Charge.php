<?php

namespace WlSdk\Wl\Pay\Account\Charge;

use WlSdk\WlSdkClient;

/**
 * Refills the user account balance by the specified payment amount or adjusts it manually.
 */
class Charge
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Refills the user account balance by the specified payment amount or adjusts it manually.
     *
     * Accepts the payment amount, account key or user-and-business identifiers, charge mode, and payment form
     * data. Processes the payment through the configured payment environment and returns the purchase key
     * when a new purchase is created (for the automatic charge mode).
     *
     * Where a payer manages the transactions of the client, an account payment and a manual credit go to the
     * account
     * balance of the payer, and the payment is a purchase of the payer. A manual debit is taken from the own
     * account
     * of the client while that account is positive, and from the payer otherwise; a manual debit greater than the
     * own
     * credit of such a client is refused with the error `debit-credit-over` on the field `m_amount`, and nothing
     * is
     * debited.
     *
     * @return ChargePostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(ChargePostRequest $request): ChargePostResponse
    {
        return new ChargePostResponse($this->client->request('/Wl/Pay/Account/Charge/Charge.json', $request->params(), 'POST'));
    }
}
