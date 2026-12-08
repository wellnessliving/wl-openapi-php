<?php

namespace WlSdk\Wl\Review;

/**
 * Response from POST
 */
class ReviewFeaturePostResponse
{
    /**
     * Key of the review that was featured before this call and is not featured now.
     *
     * Empty string if no review of the business was featured before, if it is the review of this call, or if the
     * call
     * stops featuring.
     *
     * @var string|null
     */
    public ?string $k_review_replace = null;

    public function __construct(array $data)
    {
        $this->k_review_replace = isset($data['k_review_replace']) ? (string)$data['k_review_replace'] : null;
    }
}
