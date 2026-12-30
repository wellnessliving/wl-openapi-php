<?php

namespace WlSdk\Wl\Login\Search\CreditCardSaved;

use WlSdk\WlSdkClient;

/**
 * Lists the clients of the business without a saved credit card, or with one.
 */
class ListEndpoint
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Lists the clients of the business without a saved credit card, or with one.
     *
     * The clients are the same as the Power Search criterion "Credit Card Saved" of the client search finds, with
     * the
     * answer "no", or "yes" when {@link \WlSdk\Wl\Login\Search\CreditCardSaved\ListEndpoint} is `true`. Inactive
     * clients are listed too. The list
     * holds only the clients whose profiles the current staff member may see, and it is as fresh as the index of
     * the
     * client search. The list is paged: a page holds `PAGE_SIZE` clients, and the page with the number
     * {@link \WlSdk\Wl\Login\Search\CreditCardSaved\ListEndpoint} is returned. The current user must be a staff
     * member of the business with the
     * privilege to see the client reports.
     *
     * @return ListEndpointGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(ListEndpointGetRequest $request): ListEndpointGetResponse
    {
        return new ListEndpointGetResponse($this->client->request('/Wl/Login/Search/CreditCardSaved/List.json', $request->params(), 'GET'));
    }
}
