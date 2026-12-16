<?php

namespace WlSdk\Wl\Pay\Transaction;

use WlSdk\WlSdkClient;

/**
 * Returns the details of a payment transaction.
 */
class Detail
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the details of a payment transaction.
     *
     * The current user must be a staff member of the business of the transaction with the privilege to view the
     * details of transactions. Gives the transaction, its references at the payment processor, its events, the
     * other
     * transactions of the same purchase, and the disputes at `stripe.com`.
     *
     * @return DetailGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(DetailGetRequest $request): DetailGetResponse
    {
        return new DetailGetResponse($this->client->request('/Wl/Pay/Transaction/Detail.json', $request->params(), 'GET'));
    }
}
