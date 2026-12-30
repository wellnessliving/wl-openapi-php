<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditGetResponseProductStaffRate
{
    /**
     * The key of the pay rate.
     *
     * @var string|null
     */
    public ?string $k_staff_pay = null;

    /**
     * The key of the user of the staff member.
     *
     * @var string|null
     */
    public ?string $uid_staff = null;

    public function __construct(array $data)
    {
        $this->k_staff_pay = isset($data['k_staff_pay']) ? (string)$data['k_staff_pay'] : null;
        $this->uid_staff = isset($data['uid_staff']) ? (string)$data['uid_staff'] : null;
    }
}
