<?php

namespace WlSdk\Wl\Rank;

use WlSdk\WlSdkClient;

/**
 * Saves the new order of the active belts of a category.
 */
class RankOrder
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Saves the new order of the active belts of a category.
     *
     * `a_rank` must hold every active belt of the category, and nothing else. The error `data-wrong` means an
     * empty
     * list or category, `category-wrong` means a category that is not of the business, and `data-outdated` means a
     * list that is not the list of the active belts of the category: the client shows an old list and must load it
     * again.
     *
     * @return RankOrderPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(RankOrderPostRequest $request): RankOrderPostResponse
    {
        return new RankOrderPostResponse($this->client->request('/Wl/Rank/RankOrder.json', $request->params(), 'POST'));
    }
}
