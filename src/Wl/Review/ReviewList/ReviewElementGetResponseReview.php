<?php

namespace WlSdk\Wl\Review\ReviewList;

class ReviewElementGetResponseReview
{
    /**
     * The staff members of the visit whom the review is about, sorted by name. Empty for a review of a location.
     * A staff member of the business or an admin of the project gets the full names, anybody else the names as
     * the business shows the staff members to the clients. Each element:
     *
     * @var ReviewElementGetResponseReviewReviewStaff|null
     */
    public ?ReviewElementGetResponseReviewReviewStaff $a_review_staff = null;

    /**
     * Date when review was added by user.
     *
     * @var string|null
     */
    public ?string $dt_add = null;

    /**
     * Review rate.
     *
     * @var float|null
     */
    public ?float $f_rate = null;

    /**
     * The source the review was written from. One of {@link \WlSdk\Wl\Mode\ModeSid} constants.
     * {@link \WlSdk\Wl\Mode\ModeSid} for a review written before the source of a review was saved.
     *
     * @var int|null
     * @see \WlSdk\Wl\Mode\ModeSid
     */
    public ?int $id_mode = null;

    /**
     * Status of the Review. One of {@link \WlSdk\RsReviewStatusSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsReviewStatusSid
     */
    public ?int $id_review_status = null;

    /**
     * If `true`, the review is featured. Otherwise, this will be `false`.
     *
     * @var bool|null
     */
    public ?bool $is_featured = null;

    /**
     * `true` if review is verified, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_verify = null;

    /**
     * The class or the event of the visit of the review.  `null` if
     * the review is not of a class or an event.
     *
     * @var string|null
     */
    public ?string $k_class = null;

    /**
     * The appointment service of the visit of the review.  `null`
     * if the review is not of an appointment service.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    /**
     * Client's first name who added review.
     *
     * @var string|null
     */
    public ?string $text_firstname = null;

    /**
     * Client's last name who added review.
     *
     * @var string|null
     */
    public ?string $text_lastname = null;

    /**
     * Staff reply. Can be empty.
     *
     * @var string|null
     */
    public ?string $text_reply = null;

    /**
     * Review text.
     *
     * @var string|null
     */
    public ?string $text_review = null;

    /**
     * Business name
     *
     * @var string|null
     */
    public ?string $text_business_name = null;

    /**
     * Word "response".
     *
     * @var string|null
     */
    public ?string $text_response = null;

    /**
     * The title of the class, the event or the appointment service of the review. Empty if the review has none.
     *
     * @var string|null
     */
    public ?string $text_service = null;

    /**
     * User key.
     *
     * @var string|null
     */
    public ?string $uid = null;

    /**
     * User logo.
     *
     * @var string|null
     */
    public ?string $url_logo = null;

    public function __construct(array $data)
    {
        $this->a_review_staff = isset($data['a_review_staff']) ? new ReviewElementGetResponseReviewReviewStaff((array)$data['a_review_staff']) : null;
        $this->dt_add = isset($data['dt_add']) ? (string)$data['dt_add'] : null;
        $this->f_rate = isset($data['f_rate']) ? (float)$data['f_rate'] : null;
        $this->id_mode = isset($data['id_mode']) ? (int)$data['id_mode'] : null;
        $this->id_review_status = isset($data['id_review_status']) ? (int)$data['id_review_status'] : null;
        $this->is_featured = isset($data['is_featured']) ? (bool)$data['is_featured'] : null;
        $this->is_verify = isset($data['is_verify']) ? (bool)$data['is_verify'] : null;
        $this->k_class = isset($data['k_class']) ? (string)$data['k_class'] : null;
        $this->k_service = isset($data['k_service']) ? (string)$data['k_service'] : null;
        $this->text_firstname = isset($data['text_firstname']) ? (string)$data['text_firstname'] : null;
        $this->text_lastname = isset($data['text_lastname']) ? (string)$data['text_lastname'] : null;
        $this->text_reply = isset($data['text_reply']) ? (string)$data['text_reply'] : null;
        $this->text_review = isset($data['text_review']) ? (string)$data['text_review'] : null;
        $this->text_business_name = isset($data['text_business_name']) ? (string)$data['text_business_name'] : null;
        $this->text_response = isset($data['text_response']) ? (string)$data['text_response'] : null;
        $this->text_service = isset($data['text_service']) ? (string)$data['text_service'] : null;
        $this->uid = isset($data['uid']) ? (string)$data['uid'] : null;
        $this->url_logo = isset($data['url_logo']) ? (string)$data['url_logo'] : null;
    }
}
