<?php

namespace WlSdk\Wl\Review;

use WlSdk\WlSdkClient;

/**
 * Updates the featured status of the given review for the business.
 */
class ReviewFeature
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Updates the featured status of the given review for the business.
     *
     * If featuring the review, unfeatures the currently featured review of the business and marks the specified
     * review as featured; if unfeaturing, clears the featured flag of the given review alone. Only a published
     * review
     * can be featured, besides the one that is featured already, for which nothing is written. The current user
     * must
     * have the privilege to manage client reviews and access to the location of the review.
     *
     * A business has one featured review, not a location: a staff member who may manage the reviews of one
     * location
     * alone replaces the featured review of another location as well and gets its key in
     * {@link \WlSdk\Wl\Review\ReviewFeaturePostResponse::$k_review_replace} (Titov, 2026-12-08).
     *
     * @return ReviewFeaturePostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(ReviewFeaturePostRequest $request): ReviewFeaturePostResponse
    {
        return new ReviewFeaturePostResponse($this->client->request('/Wl/Review/ReviewFeature.json', $request->params(), 'POST'));
    }
}
