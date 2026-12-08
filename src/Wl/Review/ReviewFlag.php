<?php

namespace WlSdk\Wl\Review;

use WlSdk\WlSdkClient;

/**
 * Flags the review or removes its flag.
 */
class ReviewFlag
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Flags the review or removes its flag.
     *
     * The current user must have the privilege to flag reviews and access to the location of the review.
     *
     * @return ReviewFlagPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(ReviewFlagPostRequest $request): ReviewFlagPostResponse
    {
        return new ReviewFlagPostResponse($this->client->request('/Wl/Review/ReviewFlag.json', $request->params(), 'POST'));
    }
}
