<?php

namespace WlSdk\Wl\Staff\Role;

/**
 * Response from POST
 */
class StaffRoleElementPostResponse
{
    /**
     * The staff members who had the role and were moved to the role of
     * {@link \WlSdk\Wl\Staff\Role\StaffRoleElement} or
     * {@link \WlSdk\Wl\Staff\Role\StaffRoleElement}, because the role is turned off.
     *
     * Empty when the role stays active, or nobody had the role. Every item:
     *
     * @var StaffRoleElementPostResponseStaffMove[]|null
     */
    public ?array $a_staff_move = null;

    /**
     * Key of the saved role: the key of the new role when a POST request creates a role or makes the copy of a
     * default role.
     *
     * @var string|null
     */
    public ?string $k_business_role_save = null;

    public function __construct(array $data)
    {
        $this->a_staff_move = isset($data['a_staff_move']) ? array_map(static fn ($item) => new StaffRoleElementPostResponseStaffMove((array)$item), (array)$data['a_staff_move']) : null;
        $this->k_business_role_save = isset($data['k_business_role_save']) ? (string)$data['k_business_role_save'] : null;
    }
}
