<?php

namespace WlSdk\Wl\Staff\Privilege;

/**
 * Response from GET
 */
class PrivilegeListGetResponse
{
    /**
     * List of privileges, if user is administrator.
     *
     * There is no certain list of admin privileges, as they are name-based.
     * If you need to check access to certain place contact WellnessLiving integration team.
     *
     * @var array|null
     */
    public ?array $a_privilege_passport = null;

    /**
     * List of privileges, if the given user is a staff member in the give business.
     *
     * @var int[]|null
     */
    public ?array $a_privilege_staff = null;

    /**
     * ID of the default staff role of the user in the business.
     *
     *
     *
     * `null` if the user has no staff role in the business, or no default role is set for it.
     *
     * @var int|null
     * @see \WlSdk\RsPrivilegeRoleSid
     */
    public ?int $id_privilege_role = null;

    /**
     * Whether this user is a super-administrator because he is a studio staff member.
     *
     * `true`, if this user is a super administrator because he is a studio staff member.
     * Super administrators have all privileges.
     *
     * `false` if this is an ordinary user.
     *
     * @var bool|null
     */
    public ?bool $is_admin = null;

    /**
     * Key of the staff role that the business set for the user.
     *
     *
     *
     * `null` if the user has no staff role in the business, or has a default role that the business has not
     * changed.
     *
     * @var string|null
     */
    public ?string $k_business_role = null;

    /**
     * Title of the staff role of the user in the business.
     *
     * The title that the business set for the role, or the title of the default role if the business set none.
     *
     * `null` if the user has no staff role in the business, or the role has no title.
     *
     * @var string|null
     */
    public ?string $text_business_role = null;

    public function __construct(array $data)
    {
        $this->a_privilege_passport = isset($data['a_privilege_passport']) ? (array)$data['a_privilege_passport'] : null;
        $this->a_privilege_staff = isset($data['a_privilege_staff']) ? (array)$data['a_privilege_staff'] : null;
        $this->id_privilege_role = isset($data['id_privilege_role']) ? (int)$data['id_privilege_role'] : null;
        $this->is_admin = isset($data['is_admin']) ? (bool)$data['is_admin'] : null;
        $this->k_business_role = isset($data['k_business_role']) ? (string)$data['k_business_role'] : null;
        $this->text_business_role = isset($data['text_business_role']) ? (string)$data['text_business_role'] : null;
    }
}
