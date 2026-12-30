<?php

namespace WlSdk\Wl\Shop\Supplier\Edit;

class SupplierEditGetResponseContact
{
    /**
     * The fax number, a valid phone number of at most 1024 bytes. An empty string when it is not sent.
     *
     * @var string|null
     */
    public ?string $s_fax = null;

    /**
     * The email address, a valid one. An empty string when it is not sent.
     *
     * @var string|null
     */
    public ?string $s_mail = null;

    /**
     * The name of the contact person, at most 1024 bytes. An empty string when it is not sent.
     *
     * @var string|null
     */
    public ?string $s_name = null;

    /**
     * The phone number, a valid one. An empty string when it is not sent.
     *
     * @var string|null
     */
    public ?string $s_phone = null;

    public function __construct(array $data)
    {
        $this->s_fax = isset($data['s_fax']) ? (string)$data['s_fax'] : null;
        $this->s_mail = isset($data['s_mail']) ? (string)$data['s_mail'] : null;
        $this->s_name = isset($data['s_name']) ? (string)$data['s_name'] : null;
        $this->s_phone = isset($data['s_phone']) ? (string)$data['s_phone'] : null;
    }
}
