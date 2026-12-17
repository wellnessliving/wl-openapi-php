<?php

namespace WlSdk\Wl\Shop\Supplier;

use WlSdk\WlSdkClient;

/**
 * Returns the suppliers of the business.
 */
class SupplierList
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the suppliers of the business.
     *
     * Returns the suppliers of the business, each with all its contact people, narrowed by the status and by the
     * text
     * to search for.
     *
     * The suppliers go in the stored order of the suppliers and then by the name. Nothing is changed by the call.
     *
     * @return SupplierListGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(SupplierListGetRequest $request): SupplierListGetResponse
    {
        return new SupplierListGetResponse($this->client->request('/Wl/Shop/Supplier/SupplierList.json', $request->params(), 'GET'));
    }
}
