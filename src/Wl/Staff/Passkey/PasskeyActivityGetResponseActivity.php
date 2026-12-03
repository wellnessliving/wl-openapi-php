<?php

namespace WlSdk\Wl\Staff\Passkey;

class PasskeyActivityGetResponseActivity
{
    /**
     * Date and time of the event, in UTC.
     *
     * @var string|null
     */
    public ?string $dtu_date = null;

    /**
     * `true` if the passkey was added, `false` if it was removed.
     *
     * @var bool|null
     */
    public ?bool $is_add = null;

    /**
     * Passkey key.
     *
     * @var string|null
     */
    public ?string $k_passkey_credential = null;

    /**
     * Full name of the user who made the change. An empty string if the user is not known any more.
     *
     * @var string|null
     */
    public ?string $text_actor = null;

    /**
     * Name of the passkey at the moment of the event.
     *
     * @var string|null
     */
    public ?string $text_device = null;

    /**
     * Full name of the staff member whose passkey was changed.
     *
     * @var string|null
     */
    public ?string $text_name = null;

    /**
     * Key of the staff member whose passkey was changed.
     *
     * @var string|null
     */
    public ?string $uid = null;

    /**
     * Key of the user who made the change.
     *
     * @var string|null
     */
    public ?string $uid_actor = null;

    public function __construct(array $data)
    {
        $this->dtu_date = isset($data['dtu_date']) ? (string)$data['dtu_date'] : null;
        $this->is_add = isset($data['is_add']) ? (bool)$data['is_add'] : null;
        $this->k_passkey_credential = isset($data['k_passkey_credential']) ? (string)$data['k_passkey_credential'] : null;
        $this->text_actor = isset($data['text_actor']) ? (string)$data['text_actor'] : null;
        $this->text_device = isset($data['text_device']) ? (string)$data['text_device'] : null;
        $this->text_name = isset($data['text_name']) ? (string)$data['text_name'] : null;
        $this->uid = isset($data['uid']) ? (string)$data['uid'] : null;
        $this->uid_actor = isset($data['uid_actor']) ? (string)$data['uid_actor'] : null;
    }
}
