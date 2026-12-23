<?php

namespace WlSdk\Wl\Staff;

class StaffElement79PostResponseServiceRemoveStaffPeriod
{
    /**
     * The last date of the period, for example `2026-12-31`. `null` if the period has no end date.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * The first date of the period, for example `2026-01-01`. `null` if the period has no start date.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * The end time of the period on its day, for example `18:00:00`.
     *
     * @var string|null
     */
    public ?string $dt_end_time = null;

    /**
     * The start time of the period on its day, for example `09:00:00`.
     *
     * @var string|null
     */
    public ?string $dt_start_time = null;

    /**
     * The day of the week of the period: `1` is Monday, `7` is Sunday.
     *
     * @var int|null
     */
    public ?int $i_day = null;

    /**
     * The key of the location of the period. `null` if the period has no location.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * The key of the period of the working hours.
     *
     * @var string|null
     */
    public ?string $k_staff_period = null;

    public function __construct(array $data)
    {
        $this->dl_end = isset($data['dl_end']) ? (string)$data['dl_end'] : null;
        $this->dl_start = isset($data['dl_start']) ? (string)$data['dl_start'] : null;
        $this->dt_end_time = isset($data['dt_end_time']) ? (string)$data['dt_end_time'] : null;
        $this->dt_start_time = isset($data['dt_start_time']) ? (string)$data['dt_start_time'] : null;
        $this->i_day = isset($data['i_day']) ? (int)$data['i_day'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->k_staff_period = isset($data['k_staff_period']) ? (string)$data['k_staff_period'] : null;
    }
}
