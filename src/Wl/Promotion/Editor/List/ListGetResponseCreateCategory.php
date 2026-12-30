<?php

namespace WlSdk\Wl\Promotion\Editor\List;

class ListGetResponseCreateCategory
{
    /**
     * The program of the new option of the category. One of the {@link \WlSdk\RsProgramSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsProgramSid
     */
    public ?int $id_program = null;

    /**
     * The service category. One of the {@link \WlSdk\RsProgramCategorySid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsProgramCategorySid
     */
    public ?int $id_program_category = null;

    /**
     * The link to the editor of a new option of the category.
     *
     * @var string|null
     */
    public ?string $url = null;

    public function __construct(array $data)
    {
        $this->id_program = isset($data['id_program']) ? (int)$data['id_program'] : null;
        $this->id_program_category = isset($data['id_program_category']) ? (int)$data['id_program_category'] : null;
        $this->url = isset($data['url']) ? (string)$data['url'] : null;
    }
}
