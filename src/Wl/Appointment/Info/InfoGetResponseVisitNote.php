<?php

namespace WlSdk\Wl\Appointment\Info;

class InfoGetResponseVisitNote
{
    /**
     * Type of the note. One of {@link \WlSdk\Wl\Visit\Note\Sid\NoteSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Visit\Note\Sid\NoteSid
     */
    public ?int $id_note = null;

    /**
     * Text of a quick note without HTML tags, shortened to 100 characters with three dots at the end
     * . An empty string for a SOAP note and for a quick note without text.
     *
     * @var string|null
     */
    public ?string $text_preview = null;

    public function __construct(array $data)
    {
        $this->id_note = isset($data['id_note']) ? (int)$data['id_note'] : null;
        $this->text_preview = isset($data['text_preview']) ? (string)$data['text_preview'] : null;
    }
}
