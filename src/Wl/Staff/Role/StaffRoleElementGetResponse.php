<?php

namespace WlSdk\Wl\Staff\Role;

/**
 * Response from GET
 */
class StaffRoleElementGetResponse
{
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
     * @var StaffRoleElementGetResponsePrivilege[]|null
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
     * @var StaffRoleElementGetResponseReport[]|null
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

    public function __construct(array $data)
    {
        $this->a_privilege = isset($data['a_privilege']) ? array_map(static fn ($item) => new StaffRoleElementGetResponsePrivilege((array)$item), (array)$data['a_privilege']) : null;
        $this->a_report = isset($data['a_report']) ? array_map(static fn ($item) => new StaffRoleElementGetResponseReport((array)$item), (array)$data['a_report']) : null;
        $this->id_form_amend = isset($data['id_form_amend']) ? (int)$data['id_form_amend'] : null;
        $this->id_service_apply = isset($data['id_service_apply']) ? (int)$data['id_service_apply'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->text_description = isset($data['text_description']) ? (string)$data['text_description'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
