<?php

namespace WlSdk\Wl\Classes\Period\Edit;

class PeriodEditPostResponseClassPeriod
{
    /**
     * The start time of the sessions of the schedule, local, in MySQL format: `18:30:00`.
     *
     * @var string|null
     */
    public ?string $dt_time = null;

    /**
     * The day of the week of the sessions. One of {@link \WlSdk\ADateWeekSid} constants.
     *
     * @var int|null
     */
    public ?int $i_day = null;

    /**
     * Key of the schedule.
     *
     * @var string|null
     */
    public ?string $k_class_period = null;

    public function __construct(array $data)
    {
        $this->dt_time = isset($data['dt_time']) ? (string)$data['dt_time'] : null;
        $this->i_day = isset($data['i_day']) ? (int)$data['i_day'] : null;
        $this->k_class_period = isset($data['k_class_period']) ? (string)$data['k_class_period'] : null;
    }
}
