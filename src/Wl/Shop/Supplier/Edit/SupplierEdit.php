<?php

namespace WlSdk\Wl\Shop\Supplier\Edit;

use WlSdk\WlSdkClient;

/**
 * Creates or edits a supplier.
 */
class SupplierEdit
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Creates or edits a supplier.
     *
     * Creates a new supplier of the business when no supplier key is sent, and edits the supplier otherwise. An
     * edit
     * changes only the fields that are sent and keeps the stored values of the others. The name and the note are
     * saved
     * in the language of the request. Returns the key of the saved supplier in the field `k_shop_supplier`.
     *
     * @return SupplierEditPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(SupplierEditPostRequest $request): SupplierEditPostResponse
    {
        return new SupplierEditPostResponse($this->client->request('/Wl/Shop/Supplier/Edit/SupplierEdit.json', $request->params(), 'POST'));
    }

    /**
     * Removes a supplier.
     *
     * Removes the supplier of the business and its contact people. A supplier that a product of the store uses is
     * not removed. The removal cannot be undone.
     *
     * @return SupplierEditDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(SupplierEditDeleteRequest $request): SupplierEditDeleteResponse
    {
        return new SupplierEditDeleteResponse($this->client->request('/Wl/Shop/Supplier/Edit/SupplierEdit.json', $request->params(), 'DELETE'));
    }
}
