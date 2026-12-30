<?php

namespace WlSdk\Wl\Member\Progress\Field\Edit;

/**
 * Response from POST
 */
class FieldPostResponse
{
    /**
     * Field title.
     * Only titles of the custom progress fields can be changed.
     *
     * When the field is saved and the title is sent for a custom field, it is required and must not be empty. A
     * title
     * sent for a standard measurement is ignored.
     *
     * `null` if the title is not sent: the saved title is kept.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
