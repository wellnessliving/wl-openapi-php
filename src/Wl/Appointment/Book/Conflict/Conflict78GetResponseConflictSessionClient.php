<?php

namespace WlSdk\Wl\Appointment\Book\Conflict;

class Conflict78GetResponseConflictSessionClient
{
    /**
     * Full name of the client, or the word "Walk-in" for a walk-in.
     *
     * @var string|null
     */
    public ?string $text_name = null;

    /**
     * Key of the client. `null` for a walk-in.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function __construct(array $data)
    {
        $this->text_name = isset($data['text_name']) ? (string)$data['text_name'] : null;
        $this->uid = isset($data['uid']) ? (string)$data['uid'] : null;
    }
}
