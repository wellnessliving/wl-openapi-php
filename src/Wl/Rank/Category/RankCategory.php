<?php

namespace WlSdk\Wl\Rank\Category;

use WlSdk\WlSdkClient;

/**
 * Gets belts categories list of a business.
 */
class RankCategory
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Gets belts categories list of a business.
     *
     * Returns the key and the title of every belt category of the business, in no particular order.
     *
     * @return RankCategoryGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(RankCategoryGetRequest $request): RankCategoryGetResponse
    {
        return new RankCategoryGetResponse($this->client->request('/Wl/Rank/Category/RankCategory.json', $request->params(), 'GET'));
    }

    /**
     * Creates or renames a belt category.
     *
     * Creates a category when `k_rank_category` is empty, and renames the given category otherwise. The name is
     * saved
     * in the language of the user. Returns the key of the saved category.
     *
     * @return RankCategoryPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(RankCategoryPostRequest $request): RankCategoryPostResponse
    {
        return new RankCategoryPostResponse($this->client->request('/Wl/Rank/Category/RankCategory.json', $request->params(), 'POST'));
    }

    /**
     * Deletes a belt category.
     *
     * Deletes the category together with all its belts and with the belts of the clients in it. The delete cannot
     * be
     * undone. Returns the deleted belts and the number of the clients who had a belt of the category.
     *
     * @return RankCategoryDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(RankCategoryDeleteRequest $request): RankCategoryDeleteResponse
    {
        return new RankCategoryDeleteResponse($this->client->request('/Wl/Rank/Category/RankCategory.json', $request->params(), 'DELETE'));
    }
}
