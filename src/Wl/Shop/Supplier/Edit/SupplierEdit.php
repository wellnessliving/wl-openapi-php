<?php

namespace WlSdk\Wl\Shop\Supplier\Edit;

use WlSdk\WlSdkClient;

/**
 * Returns a supplier.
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
     * Returns a supplier.
     *
     * Returns the stored fields of the supplier of the business, the title of its city, region and country, and
     * all its
     * contact people. The name and the note are returned in the language of the request, or in the nearest
     * language
     * that has them.
     *
     * Also returns the products of the store that use the supplier: the ones the user may open in
     * {@link \WlSdk\Wl\Shop\Supplier\Edit\SupplierEditGetResponse::$a_product}, and the number of the others in
     * {@link \WlSdk\Wl\Shop\Supplier\Edit\SupplierEditGetResponse::$i_product_other}.
     * A supplier that a product uses cannot be removed, so the products tell the user why.
     *
     * @return SupplierEditGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(SupplierEditGetRequest $request): SupplierEditGetResponse
    {
        return new SupplierEditGetResponse($this->client->request('/Wl/Shop/Supplier/Edit/SupplierEdit.json', $request->params(), 'GET'));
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
