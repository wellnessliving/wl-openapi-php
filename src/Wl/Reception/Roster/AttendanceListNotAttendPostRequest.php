<?php

namespace WlSdk\Wl\Reception\Roster;

class AttendanceListNotAttendPostRequest
{
    /**
     * Whether to return the checked-in visit to the booked status and never cancel the booking.
     *
     * `true` to return the visit to the booked status, whether or not the session has started. The booking is not
     * cancelled, even if it has been made a moment ago. Only a checked-in visit can be processed this way.
     *
     * `false` (the default): a booking that has been made less than 5 minutes ago is cancelled, otherwise the
     * visit
     * returns to the booked status.
     *
     * @var bool|null
     */
    public ?bool $is_cancel_skip = null;

    /**
     * The business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The visit key.
     *
     * @var string|null
     */
    public ?string $k_visit = null;

    /**
     * The secret for authenticating the attendance kiosk.
     *
     * @var string|null
     */
    public ?string $s_secret = null;

    public function params(): array
    {
        return array_filter(
            [
            'is_cancel_skip' => $this->is_cancel_skip,
            'k_business' => $this->k_business,
            'k_visit' => $this->k_visit,
            's_secret' => $this->s_secret,
            ],
            static fn ($v) => $v !== null
        );
    }
}
