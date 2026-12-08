<?php

namespace WlSdk\Wl\Rank;

use WlSdk\WlSdkClient;

/**
 * Creates or edits a belt.
 */
class RankElement
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Creates or edits a belt.
     *
     * Creates a belt in the category `k_rank_category` when `k_rank` is empty, and edits the belt `k_rank`
     * otherwise. An edit changes only the fields that the request sends. The name and the description are saved in
     * the language of the user. Returns the key of the saved belt.
     *
     * @return RankElementPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(RankElementPostRequest $request): RankElementPostResponse
    {
        return new RankElementPostResponse($this->client->request('/Wl/Rank/RankElement.json', $request->params(), 'POST'));
    }
}
