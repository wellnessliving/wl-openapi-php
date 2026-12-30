<?php

namespace WlSdk\Wl\Review;

class ReviewFlagPostRequest
{
    /**
     * Whether the review is flagged.
     *
     * `true` to flag the review, `false` to remove the flag.
     *
     * @var bool|null
     */
    public ?bool $is_flag = true;

    /**
     * Key of the business to which the review belongs.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the review.
     *
     * @var string|null
     */
    public ?string $k_review = null;

    public function params(): array
    {
        return array_filter(
            [
            'is_flag' => $this->is_flag,
            'k_business' => $this->k_business,
            'k_review' => $this->k_review,
            ],
            static fn ($v) => $v !== null
        );
    }
}
