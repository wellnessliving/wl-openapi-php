<?php

namespace WlSdk\Wl\Shop\Supplier;

use WlSdk\WlSdkClient;

/**
 * Saves the order of the suppliers that the person sees.
 */
class SupplierOrder
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Saves the order of the suppliers that the person sees.
     *
     * Moves the suppliers that are named in {@link \WlSdk\Wl\Shop\Supplier\SupplierOrder} among the places that
     * they hold,
     * as the field describes, and keeps every other supplier of the business where it stands. Nothing is saved
     * when any
     * key is refused.
     *
     * @return SupplierOrderPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(SupplierOrderPostRequest $request): SupplierOrderPostResponse
    {
        return new SupplierOrderPostResponse($this->client->request('/Wl/Shop/Supplier/SupplierOrder.json', $request->params(), 'POST'));
    }
}
