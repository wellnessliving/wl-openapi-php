<?php

namespace WlSdk\Wl\Promotion\Editor\List;

class ListGetResponseCreate
{
    /**
     * The service categories that the dialog offers for the type, in the order of the design. The categories that
     * the
     * business turned off are not in it. Empty for the type that has no service category (the package).
     *
     * @var ListGetResponseCreateCategory|null
     */
    public ?ListGetResponseCreateCategory $a_category = null;

    /**
     * The program of the new option when the type has no service category chosen. One of the {@link
     * \WlSdk\RsProgramSid}
     * constants.
     *
     * @var int|null
     * @see \WlSdk\RsProgramSid
     */
    public ?int $id_program = null;

    /**
     * The type of the Purchase Option. One of the {@link \WlSdk\Wl\Promotion\Editor\List\ListCreateTypeEnum}
     * cases.
     *
     * @var int|null
     * @see \WlSdk\Wl\Promotion\Editor\List\ListCreateTypeEnum
     */
    public ?int $id_type = null;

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
        $this->a_category = isset($data['a_category']) ? new ListGetResponseCreateCategory((array)$data['a_category']) : null;
        $this->id_program = isset($data['id_program']) ? (int)$data['id_program'] : null;
        $this->id_type = isset($data['id_type']) ? (int)$data['id_type'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
        $this->url = isset($data['url']) ? (string)$data['url'] : null;
    }
}
