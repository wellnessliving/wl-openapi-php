<?php

namespace WlSdk\Wl\Classes\Period\Edit;

/**
 * Response from DELETE
 */
class PeriodEditDeleteResponse
{
    /**
     * Keys of the schedules of the removed instance.
     *
     * @var string[]|null
     */
    public ?array $a_class_period_remove = null;

    /**
     * Key of the instance of the event that took over the requirements of the visits of the removed instance.
     *
     * @var string|null
     */
    public ?string $k_class_take = null;

    public function __construct(array $data)
    {
        $this->a_class_period_remove = isset($data['a_class_period_remove']) ? (array)$data['a_class_period_remove'] : null;
        $this->k_class_take = isset($data['k_class_take']) ? (string)$data['k_class_take'] : null;
    }
}
