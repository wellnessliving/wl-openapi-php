<?php

namespace WlSdk\Wl\Shop\Supplier;

class SupplierListGetResponseSupplierContact
{
    /**
     * The fax number. An empty string when there is none.
     *
     * @var string|null
     */
    public ?string $s_fax = null;

    /**
     * The email address. An empty string when there is none.
     *
     * @var string|null
     */
    public ?string $s_mail = null;

    /**
     * The name of the contact person. An empty string when there is none.
     *
     * @var string|null
     */
    public ?string $s_name = null;

    /**
     * The phone number. An empty string when there is none.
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
