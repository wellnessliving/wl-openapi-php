<?php

namespace WlSdk\Wl\Login\Search\CreditCardSaved;

class ListGetResponseClient
{
    /**
     * Member ID of the client in the business. An empty string if the client has no member ID.
     *
     * @var string|null
     */
    public ?string $text_member = null;

    /**
     * Full name of the client.
     *
     * @var string|null
     */
    public ?string $text_name = null;

    /**
     * Key of the client.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function __construct(array $data)
    {
        $this->text_member = isset($data['text_member']) ? (string)$data['text_member'] : null;
        $this->text_name = isset($data['text_name']) ? (string)$data['text_name'] : null;
        $this->uid = isset($data['uid']) ? (string)$data['uid'] : null;
    }
}
