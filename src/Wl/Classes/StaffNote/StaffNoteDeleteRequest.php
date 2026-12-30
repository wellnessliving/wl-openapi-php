<?php

namespace WlSdk\Wl\Classes\StaffNote;

class StaffNoteDeleteRequest
{
    /**
     * Start of the session, UTC, MySQL format.
     *
     * @var string|null
     */
    public ?string $dtu_date = null;

    /**
     * Business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the session schedule.
     *
     * @var string|null
     */
    public ?string $k_class_period = null;

    public function params(): array
    {
        return array_filter(
            [
            'dtu_date' => $this->dtu_date,
            'k_business' => $this->k_business,
            'k_class_period' => $this->k_class_period,
            ],
            static fn ($v) => $v !== null
        );
    }
}
