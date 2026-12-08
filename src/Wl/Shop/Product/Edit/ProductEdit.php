<?php

namespace WlSdk\Wl\Shop\Product\Edit;

use WlSdk\WlSdkClient;

/**
 * Returns a product.
 */
class ProductEdit
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns a product.
     *
     * Returns the product in the field `a_product`, or the values of a new product when no product key is sent.
     * The
     * stock is returned for the locations that the user may edit.
     *
     * @return ProductEditGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(ProductEditGetRequest $request): ProductEditGetResponse
    {
        return new ProductEditGetResponse($this->client->request('/Wl/Shop/Product/Edit/ProductEdit.json', $request->params(), 'GET'));
    }

    /**
     * Creates or edits a product.
     *
     * Creates a new product of the business when no product key is sent, and edits the product otherwise. An edit
     * changes only the keys of `a_product` that are sent and keeps the stored values of the others. The checks are
     * the ones of the page of a product. Returns the key of the saved product in the field `k_shop_product_save`,
     * and
     * the packages from which a switched off product was removed in the field `a_package_remove`.
     *
     * @return ProductEditPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(ProductEditPostRequest $request): ProductEditPostResponse
    {
        return new ProductEditPostResponse($this->client->request('/Wl/Shop/Product/Edit/ProductEdit.json', $request->params(), 'POST'));
    }

    /**
     * Deletes a product.
     *
     * Deletes a product of the business that was never sold, together with its options and its links to packages,
     * gift cards, discount codes, add-ons, QUICK buy, forms, automations and bulk billing batches. Returns the
     * removed
     * links in the field `a_delete_link`. The delete cannot be undone.
     *
     * @return ProductEditDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(ProductEditDeleteRequest $request): ProductEditDeleteResponse
    {
        return new ProductEditDeleteResponse($this->client->request('/Wl/Shop/Product/Edit/ProductEdit.json', $request->params(), 'DELETE'));
    }
}
