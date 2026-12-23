<?php

namespace WlSdk\Wl\Staff;

class StaffElement79PostResponseServiceRemove
{
    /**
     * The periods of the working hours of the staff member from which the appointment type was removed. Empty if
     * no period of the working hours named the appointment type. Every element is one period, as it is stored:
     *
     * @var StaffElement79PostResponseServiceRemoveStaffPeriod|null
     */
    public ?StaffElement79PostResponseServiceRemoveStaffPeriod $a_staff_period = null;

    /**
     * The key of the appointment type.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    /**
     * The key of the pay rate that the staff member had for the appointment type. `null` if the staff member had
     * no pay rate for it.
     *
     * @var string|null
     */
    public ?string $k_staff_pay = null;

    public function __construct(array $data)
    {
        $this->a_staff_period = isset($data['a_staff_period']) ? new StaffElement79PostResponseServiceRemoveStaffPeriod((array)$data['a_staff_period']) : null;
        $this->k_service = isset($data['k_service']) ? (string)$data['k_service'] : null;
        $this->k_staff_pay = isset($data['k_staff_pay']) ? (string)$data['k_staff_pay'] : null;
    }
}
