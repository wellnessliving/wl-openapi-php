<?php

namespace WlSdk\Wl\Staff\Role;

class StaffRoleElementGetResponsePrivilege
{
    /**
     * The permission. One of {@link \WlSdk\Wl\Privilege\PrivilegeSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Privilege\PrivilegeSid
     */
    public ?int $id_privilege = null;

    /**
     * `true` if the role grants the permission, `false` if it does not.
     *
     * @var bool|null
     */
    public ?bool $is_on = null;

    public function __construct(array $data)
    {
        $this->id_privilege = isset($data['id_privilege']) ? (int)$data['id_privilege'] : null;
        $this->is_on = isset($data['is_on']) ? (bool)$data['is_on'] : null;
    }
}
