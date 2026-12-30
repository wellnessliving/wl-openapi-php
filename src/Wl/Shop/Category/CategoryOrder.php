<?php

namespace WlSdk\Wl\Shop\Category;

use WlSdk\WlSdkClient;

/**
 * Sets the order of the store categories.
 */
class CategoryOrder
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Sets the order of the store categories.
     *
     * The given categories come first, in the given order. The categories of the business that are not given, the
     * inactive ones among them, follow in their current order, so a list of all the categories sets the whole
     * order and
     * a shorter list moves the given categories to the top. The system "Unassigned" category is not ordered: it is
     * always the last one, and it has no key to give.
     *
     * @return CategoryOrderPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(CategoryOrderPostRequest $request): CategoryOrderPostResponse
    {
        return new CategoryOrderPostResponse($this->client->request('/Wl/Shop/Category/CategoryOrder.json', $request->params(), 'POST'));
    }
}
