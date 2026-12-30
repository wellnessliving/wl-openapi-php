<?php

namespace WlSdk\Wl\Review\ReviewList;

class ReviewElementGetResponseReviewReviewStaff
{
    /**
     * The name of the staff member. Empty if the staff member no longer exists.
     *
     * @var string|null
     */
    public ?string $text_staff = null;

    /**
     * Key of the user of the staff member.
     *
     * @var string|null
     */
    public ?string $uid_staff = null;

    public function __construct(array $data)
    {
        $this->text_staff = isset($data['text_staff']) ? (string)$data['text_staff'] : null;
        $this->uid_staff = isset($data['uid_staff']) ? (string)$data['uid_staff'] : null;
    }
}
