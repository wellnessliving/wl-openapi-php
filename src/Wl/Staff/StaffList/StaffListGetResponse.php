<?php

namespace WlSdk\Wl\Staff\StaffList;

/**
 * Response from GET
 */
class StaffListGetResponse
{
    /**
     * Information about staff members.
     * Each array index is the staff member keys.
     * Each array element is an array containing the following fields:
     *
     * @var StaffListGetResponseStaff[]|null
     */
    public ?array $a_staff = null;

    /**
     * The staff members in the order set in Setup > Staff > Staff Members.
     *
     * Contains the `uid_staff` of every staff member of {@link
     * \WlSdk\Wl\Staff\StaffList\StaffListGetResponse::$a_staff}, in the order to show them in.
     * Use it instead of the order of the keys of `a_staff`: a JSON object keyed by numeric values loses its order
     * on the client.
     * It always holds `uid_staff`, even for applications that receive `k_staff` as the keys of `a_staff`.
     *
     * @var string[]|null
     */
    public ?array $a_staff_order = null;

    public function __construct(array $data)
    {
        $this->a_staff = isset($data['a_staff']) ? array_map(static fn ($item) => new StaffListGetResponseStaff((array)$item), (array)$data['a_staff']) : null;
        $this->a_staff_order = isset($data['a_staff_order']) ? (array)$data['a_staff_order'] : null;
    }
}
