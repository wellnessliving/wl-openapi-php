<?php

namespace WlSdk\Wl\Classes\Tab;

use WlSdk\WlSdkClient;

/**
 * Sets the order of the Book Now tabs of a business.
 */
class TabOrder
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Sets the order of the Book Now tabs of a business.
     *
     * The list replaces the whole saved order of the business: the tabs that are not in the list are shown after
     * the
     * listed ones, and an empty list returns the default order. Every custom tab of the list must be a tab of the
     * business, a hidden one too. The user needs the privilege to edit the design of the business
     * . The result is the saved order.
     *
     * @return TabOrderPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(TabOrderPostRequest $request): TabOrderPostResponse
    {
        return new TabOrderPostResponse($this->client->request('/Wl/Classes/Tab/TabOrder.json', $request->params(), 'POST'));
    }
}
