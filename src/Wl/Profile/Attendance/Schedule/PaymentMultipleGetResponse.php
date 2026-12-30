<?php

namespace WlSdk\Wl\Profile\Attendance\Schedule;

/**
 * Response from GET
 */
class PaymentMultipleGetResponse
{
    /**
     * Clients' data.
     * Clients with unpaid appointments data, each element has next structure:
     *
     * @var PaymentMultipleGetResponseClient|null
     */
    public ?PaymentMultipleGetResponseClient $a_client = null;

    /**
     * List of available staff members for tips.
     *
     * Each element:
     *
     * @var PaymentMultipleGetResponseStaffList|null
     */
    public ?PaymentMultipleGetResponseStaffList $a_staff_list = null;

    /**
     * Total number of the listed appointments.
     *
     * It is the number of the rows of `a_service` of all the clients. With {@link
     * \WlSdk\Wl\Profile\Attendance\Schedule\PaymentMultiple} set
     * to `true` they are the unpaid appointments only. With {@link
     * \WlSdk\Wl\Profile\Attendance\Schedule\PaymentMultiple} and
     * {@link \WlSdk\Wl\Profile\Attendance\Schedule\PaymentMultiple} set to `true` and {@link
     * \WlSdk\Wl\Profile\Attendance\Schedule\PaymentMultiple} set to `false`
     * the early-cancelled appointments are counted too, although they owe nothing.
     *
     * @var int|null
     */
    public ?int $i_unpaid_number = null;

    /**
     * Whether tips are accepted.
     *
     * @var bool|null
     */
    public ?bool $is_tip = null;

    public function __construct(array $data)
    {
        $this->a_client = isset($data['a_client']) ? new PaymentMultipleGetResponseClient((array)$data['a_client']) : null;
        $this->a_staff_list = isset($data['a_staff_list']) ? new PaymentMultipleGetResponseStaffList((array)$data['a_staff_list']) : null;
        $this->i_unpaid_number = isset($data['i_unpaid_number']) ? (int)$data['i_unpaid_number'] : null;
        $this->is_tip = isset($data['is_tip']) ? (bool)$data['is_tip'] : null;
    }
}
