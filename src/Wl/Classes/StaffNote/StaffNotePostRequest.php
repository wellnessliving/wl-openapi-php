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
     * XML of the note to save, as the visual editor produced it. The server cleans it and returns the result in
     * {@link \WlSdk\Wl\Classes\StaffNote\StaffNoteGetResponse::$html_note}.
     *
     * A note of more than 600 visible characters is refused.
     *
     * @var string|null
     */
    public ?string $xml_note = null;

    public function params(): array
    {
        return array_filter(
            [
            'dtu_date' => $this->dtu_date,
            'k_business' => $this->k_business,
            'k_class_period' => $this->k_class_period,
            'xml_note' => $this->xml_note,
            ],
            static fn ($v) => $v !== null
        );
    }
}
