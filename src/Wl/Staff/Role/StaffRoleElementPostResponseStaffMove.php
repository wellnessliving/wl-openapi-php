<?php

namespace WlSdk\Wl\Staff\Role;

class StaffRoleElementPostResponseStaffMove
{
    /**
     * Name of the staff member.
     *
     * @var string|null
     */
    public ?string $text_name = null;

    /**
     * User key of the staff member.
     *
     * @var string|null
     */
    public ?string $uid_staff = null;

    public function __construct(array $data)
    {
        $this->text_name = isset($data['text_name']) ? (string)$data['text_name'] : null;
        $this->uid_staff = isset($data['uid_staff']) ? (string)$data['uid_staff'] : null;
    }
}
