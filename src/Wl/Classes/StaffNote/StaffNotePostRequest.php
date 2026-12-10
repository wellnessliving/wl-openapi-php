<?php

namespace WlSdk\Wl\Classes\StaffNote;

class StaffNotePostRequest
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

    /**
     * HTML of the note the session shows.
     *
     * On POST it is the note to save, as the editor produced it. On return it is the clean saved note.
     *
     * A note of more than 600 visible characters is refused.
     *
     * @var string|null
     */
    public ?string $html_note = null;

    public function params(): array
    {
        return array_filter(
            [
            'dtu_date' => $this->dtu_date,
            'k_business' => $this->k_business,
            'k_class_period' => $this->k_class_period,
            'html_note' => $this->html_note,
            ],
            static fn ($v) => $v !== null
        );
    }
}
