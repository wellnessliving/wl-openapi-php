<?php

namespace WlSdk\Wl\Classes\StaffNote;

/**
 * Response from DELETE
 */
class StaffNoteDeleteResponse
{
    /**
     * Whether the user can change the note.
     *
     * @var bool|null
     */
    public ?bool $can_edit = null;

    /**
     * HTML of the note the session shows.
     *
     * On POST it is the note to save, as the editor produced it. On return it is the clean saved note.
     *
     * A longer HTML is refused before the sanitizer reads it, because the limit of the text, 600 characters, is
     * checked
     * only after the cleaning. 16383 characters of 4 bytes of UTF-8 each fill the `blob` column of the note.
     *
     * @var string|null
     */
    public ?string $html_note = null;

    /**
     * Where the shown note comes from. One of {@link \WlSdk\Wl\Classes\StaffNote\StaffNoteLayerEnum} values.
     *
     * @var int|null
     * @see \WlSdk\Wl\Classes\StaffNote\StaffNoteLayerEnum
     */
    public ?int $id_layer = null;

    /**
     * Where the session takes its note from without a note of its own. One of {@link
     * \WlSdk\Wl\Classes\StaffNote\StaffNoteLayerEnum} values:
     * `SCHEDULE`, `CLASS_DEFAULT` or `NONE`. It equals `id_layer` when the session has no note of its own.
     *
     * @var int|null
     * @see \WlSdk\Wl\Classes\StaffNote\StaffNoteLayerEnum
     */
    public ?int $id_layer_fallback = null;

    public function __construct(array $data)
    {
        $this->can_edit = isset($data['can_edit']) ? (bool)$data['can_edit'] : null;
        $this->html_note = isset($data['html_note']) ? (string)$data['html_note'] : null;
        $this->id_layer = isset($data['id_layer']) ? (int)$data['id_layer'] : null;
        $this->id_layer_fallback = isset($data['id_layer_fallback']) ? (int)$data['id_layer_fallback'] : null;
    }
}
