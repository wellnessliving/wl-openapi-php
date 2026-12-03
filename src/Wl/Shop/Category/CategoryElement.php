<?php

namespace WlSdk\Wl\Shop\Category;

use WlSdk\WlSdkClient;

/**
 * Edits a store category.
 */
class CategoryElement
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Edits a store category.
     *
     * Changes the title, the description, the default flag and the sort of the items of a category, or the default
     * flag and the sort of the system "Unassigned" category. Only the values that are sent change, the others are
     * kept.
     * The title and the description are those of the language of the user. Every value is checked before anything
     * is
     * saved.
     *
     * @return CategoryElementPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(CategoryElementPostRequest $request): CategoryElementPostResponse
    {
        return new CategoryElementPostResponse($this->client->request('/Wl/Shop/Category/CategoryElement.json', $request->params(), 'POST'));
    }

    /**
     * Removes a store category.
     *
     * With a substitute category, the products, the discount codes, the Purchase Options and the classes of the
     * removed category are moved to it. Without it, they are only taken out of the removed category. In both cases
     * the
     * result lists the items that were in the removed category. The last category of the business that holds items
     * can not be removed.
     *
     * @return CategoryElementDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(CategoryElementDeleteRequest $request): CategoryElementDeleteResponse
    {
        return new CategoryElementDeleteResponse($this->client->request('/Wl/Shop/Category/CategoryElement.json', $request->params(), 'DELETE'));
    }
}
