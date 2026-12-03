<?php

namespace WlSdk\Wl\Staff\Role;

class StaffRoleElementPostRequest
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

    /**
     * The permissions of the role.
     *
     * In the result: every permission once, except the ones that {@link
     * \WlSdk\Wl\Staff\Role\StaffRoleElementGetResponse::$id_service_apply} and
     * {@link \WlSdk\Wl\Staff\Role\StaffRoleElementGetResponse::$id_form_amend} store.
     *
     * In a POST request: the permissions to change. A permission that is not sent keeps its value. A change of a
     * permission that the user may not change on the staff role page is refused, and so is a permission turned on
     * that
     * the user does not have, unless the user is an administrator. The permissions that
     * {@link \WlSdk\Wl\Staff\Role\StaffRoleElementGetResponse::$id_service_apply} and {@link
     * \WlSdk\Wl\Staff\Role\StaffRoleElementGetResponse::$id_form_amend} store are refused
     * here.
     *
     * Every item:
     *
     * @var array[]|null
     */
    public ?array $a_privilege = null;

    /**
     * The reports that the role may open, for every report category.
     *
     * In the result: every category. A category of a permission that the role does not have still lists its
     * reports.
     *
     * In a POST request: the categories to change. A category that is not sent keeps its reports. A category that
     * is
     * sent while the role has its permission must have at least one report of the category, unless the category
     * has no
     * report for the business; the reports that the category does not have are left out.
     *
     * Every item:
     *
     * @var array[]|null
     */
    public ?array $a_report = null;

    /**
     * The choice of Amending forms: which completed forms the staff of the role may amend.
     *
     * {@link \WlSdk\Wl\Privilege\ButtonTypeSid} - the forms of their own clients, {@link
     * \WlSdk\Wl\Privilege\ButtonTypeSid} - the forms of the
     * clients of their locations, {@link \WlSdk\Wl\Privilege\ButtonTypeSid} - all the forms.
     *
     * In a POST request: `null` if it is not sent: the choice is kept.
     *
     * @var int|null
     * @see \WlSdk\Wl\Privilege\ButtonTypeSid
     */
    public ?int $id_form_amend = null;

    /**
     * ID of the default role to move the staff members of the role to, when the role is turned off and that
     * default
     * role was never changed by the business.
     *
     * Ignored when {@link \WlSdk\Wl\Staff\Role\StaffRoleElement} is sent. `null` if it is not sent.
     *
     * @var int|null
     * @see \WlSdk\RsPrivilegeRoleSid
     */
    public ?int $id_privilege_role_substitute = null;

    /**
     * The choice of Services and schedules: whose schedules the staff of the role work with.
     *
     * {@link \WlSdk\Wl\Privilege\ButtonTypeSid} - their own schedules, {@link \WlSdk\Wl\Privilege\ButtonTypeSid} -
     * all the schedules,
     * {@link \WlSdk\Wl\Privilege\ButtonTypeSid} - the choice is made for every permission of the schedules apart.
     *
     * In a POST request: `null` if it is not sent: the choice is kept.
     *
     * @var int|null
     * @see \WlSdk\Wl\Privilege\ButtonTypeSid
     */
    public ?int $id_service_apply = null;

    /**
     * Whether the role is active.
     *
     * `true` if the role is active, `false` if it is turned off. To turn off a role that staff members have, send
     * also
     * the role to move them to: {@link \WlSdk\Wl\Staff\Role\StaffRoleElement} or
     * {@link \WlSdk\Wl\Staff\Role\StaffRoleElement}.
     *
     * In a POST request: `null` if it is not sent: the value is kept, and a new role is active.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * Key of the role to move the staff members of the role to, when the role is turned off.
     *
     *
     * An active role of the business, not the role itself. `null` if it is not sent.
     *
     * @var string|null
     */
    public ?string $k_business_role_substitute = null;

    /**
     * Description of the role.
     *
     * In a POST request: at most 4128 characters. `null` if it is not sent: the description is kept.
     *
     * @var string|null
     */
    public ?string $text_description = null;

    /**
     * Title of the role.
     *
     * In a POST request: at most 255 characters, the spaces around it are removed, and an empty title is refused.
     * `null` if it is not sent: the title is kept; a new role must have a title.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_privilege_role' => $this->id_privilege_role,
            'k_business' => $this->k_business,
            'k_business_role' => $this->k_business_role,
            'a_privilege' => $this->a_privilege,
            'a_report' => $this->a_report,
            'id_form_amend' => $this->id_form_amend,
            'id_privilege_role_substitute' => $this->id_privilege_role_substitute,
            'id_service_apply' => $this->id_service_apply,
            'is_active' => $this->is_active,
            'k_business_role_substitute' => $this->k_business_role_substitute,
            'text_description' => $this->text_description,
            'text_title' => $this->text_title,
            ],
            static fn ($v) => $v !== null
        );
    }
}
