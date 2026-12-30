<?php

namespace WlSdk\Wl\Resource\Edit;

use WlSdk\WlSdkClient;

/**
 * Returns the settings of the asset.
 */
class ResourceEdit
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the settings of the asset.
     *
     * For a new asset (`k_resource` is `'0'`) returns the settings that a new asset of the category
     * `k_resource_type`
     * starts with, with the booking policies of the business.
     *
     * @return ResourceEditGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(ResourceEditGetRequest $request): ResourceEditGetResponse
    {
        return new ResourceEditGetResponse($this->client->request('/Wl/Resource/Edit/ResourceEdit.json', $request->params(), 'GET'));
    }

    /**
     * Creates or edits the asset.
     *
     * Saves the sent settings over the saved ones (over the settings of a new asset when `k_resource` is `'0'`),
     * with
     * the checks and the effects of the page of the back office that edits an asset. While the booking is off, the
     * prices, the purchase rule, the deposit, the taxes and the booking interval are kept and checked as they are.
     * Returns the key of the saved asset.
     *
     * @return ResourceEditPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(ResourceEditPostRequest $request): ResourceEditPostResponse
    {
        return new ResourceEditPostResponse($this->client->request('/Wl/Resource/Edit/ResourceEdit.json', $request->params(), 'POST'));
    }

    /**
     * Removes the asset.
     *
     * The asset is removed with every record of it: its bookings, its working hours, its records in the purchase
     * options, the discount codes and the bundles. An asset used by an active service, by a class session that is
     * not over, or reserved for a session that is not over, is not removed; nor is an asset bought in a purchase.
     * Returns the count of the records of each kind that were removed with the asset.
     *
     * @return ResourceEditDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(ResourceEditDeleteRequest $request): ResourceEditDeleteResponse
    {
        return new ResourceEditDeleteResponse($this->client->request('/Wl/Resource/Edit/ResourceEdit.json', $request->params(), 'DELETE'));
    }
}
