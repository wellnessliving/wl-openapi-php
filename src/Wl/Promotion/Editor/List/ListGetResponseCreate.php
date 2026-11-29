<?php

namespace WlSdk\Wl\Promotion\Editor\List;

class ListGetResponseCreate
{
    /**
     * The program of the new option. One of the {@link \WlSdk\RsProgramSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsProgramSid
     */
    public ?int $id_program = null;

    /**
     * The title of the type.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    /**
     * The link to the editor of a new option of the type.
     *
     * @var string|null
     */
    public ?string $url = null;

    public function __construct(array $data)
    {
        $this->id_program = isset($data['id_program']) ? (int)$data['id_program'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
        $this->url = isset($data['url']) ? (string)$data['url'] : null;
    }
}
