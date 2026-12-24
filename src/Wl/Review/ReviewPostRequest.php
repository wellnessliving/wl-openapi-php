<?php

namespace WlSdk\Wl\Review;

class ReviewPostRequest
{
    /**
     * The staff members of the visit whom the review is about, as the client picked them.
     *
     * Empty if the client picked nobody: then the review is about every staff member of the visit. Each picked
     * staff
     * member must be a staff member of the visit. A review without a visit of the client at the location has no
     * staff
     * members, so a list that is not empty is refused for it with the error `review-staff-visit`.
     *
     * @var string[]|null
     */
    public ?array $a_uid_staff = null;

    /**
     * The rating given to the location (1 to 5 stars).
     *
     * This will be `null` if not set yet.
     *
     * @var int|null
     */
    public ?int $i_rate = null;

    /**
     * The source the review is written from.
     *
     * One of {@link \WlSdk\Wl\Mode\ModeSid}, {@link \WlSdk\Wl\Mode\ModeSid}, {@link \WlSdk\Wl\Mode\ModeSid},
     * {@link \WlSdk\Wl\Mode\ModeSid}, {@link \WlSdk\Wl\Mode\ModeSid} and {@link \WlSdk\Wl\Mode\ModeSid}. Any other
     * value is
     * refused with the error `mode-invalid`. `0` or not sent to take the mode of the current request.
     *
     * @var int|null
     * @see \WlSdk\Wl\Mode\ModeSid
     */
    public ?int $id_mode = null;

    /**
     * The key of a location.
     *
     * This will be `null` if not loaded yet.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * Visit key.
     * Can be `null` if the review is not connected to a visit.
     *
     * @var string|null
     */
    public ?string $k_visit = null;

    /**
     * The text of the review.
     *
     * This will be `null` if not set yet.
     *
     * @var string|null
     */
    public ?string $s_text = null;

    public function params(): array
    {
        return array_filter(
            [
            'a_uid_staff' => $this->a_uid_staff,
            'i_rate' => $this->i_rate,
            'id_mode' => $this->id_mode,
            'k_location' => $this->k_location,
            'k_visit' => $this->k_visit,
            's_text' => $this->s_text,
            ],
            static fn ($v) => $v !== null
        );
    }
}
