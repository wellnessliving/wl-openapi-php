<?php

namespace WlSdk\Wl\Holiday\Edit;

class HolidayAffectGetResponseClient
{
    /**
     * The visits of the client that the closed day would cancel, by their start. Each element is an array:
     *
     * @var HolidayAffectGetResponseClientVisit|null
     */
    public ?HolidayAffectGetResponseClientVisit $a_visit = null;

    /**
     * The number of the visits of the client that the closed day would cancel.
     *
     * @var int|null
     */
    public ?int $i_affect = null;

    /**
     * The email address that the client is reached by. `null` if the client has no email address.
     *
     * @var string|null
     */
    public ?string $text_mail = null;

    /**
     * The name of the client.
     *
     * @var string|null
     */
    public ?string $text_name = null;

    /**
     * The phone number that the client is reached by. An empty string if the client has no phone number.
     *
     * @var string|null
     */
    public ?string $text_phone = null;

    /**
     * The key of the client.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function __construct(array $data)
    {
        $this->a_visit = isset($data['a_visit']) ? new HolidayAffectGetResponseClientVisit((array)$data['a_visit']) : null;
        $this->i_affect = isset($data['i_affect']) ? (int)$data['i_affect'] : null;
        $this->text_mail = isset($data['text_mail']) ? (string)$data['text_mail'] : null;
        $this->text_name = isset($data['text_name']) ? (string)$data['text_name'] : null;
        $this->text_phone = isset($data['text_phone']) ? (string)$data['text_phone'] : null;
        $this->uid = isset($data['uid']) ? (string)$data['uid'] : null;
    }
}
