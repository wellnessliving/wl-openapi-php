<?php

namespace WlSdk\Wl\Promotion\Staff;

/**
 * Response from GET
 */
class PromotionStaffListGetResponse
{
    /**
     * The automatic commissions that the Purchase Option gives the staff members: one element for each staff
     * member,
     * sorted by the full name of the staff member, then by the key of the user of the staff member. Empty when the
     * business does not give automatic commissions for the products, and when the Purchase Option gives none.
     *
     * @var PromotionStaffListGetResponseStaff[]|null
     */
    public ?array $a_staff = null;

    public function __construct(array $data)
    {
        $this->a_staff = isset($data['a_staff']) ? array_map(static fn ($item) => new PromotionStaffListGetResponseStaff((array)$item), (array)$data['a_staff']) : null;
    }
}
