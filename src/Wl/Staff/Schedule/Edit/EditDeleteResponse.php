<?php

namespace WlSdk\Wl\Staff\Schedule\Edit;

/**
 * Response from DELETE
 */
class EditDeleteResponse
{
    /**
     * The working hours that hold the range after the change: the part before the range and the part after it,
     * when such parts are created, and, for a change, the changed working hours themselves. Deleted working hours
     * are
     * not returned.
     *
     * @var string[]|null
     */
    public ?array $a_staff_period_save = null;

    public function __construct(array $data)
    {
        $this->a_staff_period_save = isset($data['a_staff_period_save']) ? (array)$data['a_staff_period_save'] : null;
    }
}
