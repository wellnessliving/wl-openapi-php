<?php

namespace WlSdk\Wl\Staff\Role;

class StaffRoleElementGetRequest
{
    /**
     * ID of a default role that the business never changed.
     *
     * When the business has a copy of this default role, the copy is the role. When it has none, a POST request
     * makes
     * the copy. Ignored when {@link \WlSdk\Wl\Staff\Role\StaffRoleElement} is sent. `null` when a role is named by
     * its
     * key, or a POST request creates a custom role.
     *
     * @var int|null
     * @see \WlSdk\RsPrivilegeRoleSid
     */
    public ?int $id_privilege_role = null;

    /**
     * Key of the business.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the role.
     *
     *
     * `null` when a default role is named by {@link \WlSdk\Wl\Staff\Role\StaffRoleElement}, or a POST request
     * creates
     * a custom role.
     *
     * @var string|null
     */
    public ?string $k_business_role = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_privilege_role' => $this->id_privilege_role,
            'k_business' => $this->k_business,
            'k_business_role' => $this->k_business_role,
            ],
            static fn ($v) => $v !== null
        );
    }
}
