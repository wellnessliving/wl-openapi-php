<?php

namespace WlSdk\Wl\Staff\Role;

class StaffRoleElementPostResponseStaffMove
{
    /**
     * Key of the staff member.
     *
     * @var string|null
     */
    public ?string $k_staff = null;

    /**
     * Name of the staff member.
     *
     * @var string|null
     */
    public ?string $text_name = null;

    public function __construct(array $data)
    {
        $this->k_staff = isset($data['k_staff']) ? (string)$data['k_staff'] : null;
        $this->text_name = isset($data['text_name']) ? (string)$data['text_name'] : null;
    }
}
