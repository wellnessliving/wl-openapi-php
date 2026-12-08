<?php

namespace WlSdk\Wl\Resource\Edit;

class ResourceEditGetResponseResourceMemberGroupBookWindow
{
    /**
     * Clients of the group may book at most this time before the start of a session.
     *
     * @var int|null
     */
    public ?int $i_book_future = null;

    /**
     * Unit of `i_book_future`. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_book_future = null;

    public function __construct(array $data)
    {
        $this->i_book_future = isset($data['i_book_future']) ? (int)$data['i_book_future'] : null;
        $this->id_book_future = isset($data['id_book_future']) ? (int)$data['id_book_future'] : null;
    }
}
