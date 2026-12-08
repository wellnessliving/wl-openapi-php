<?php

namespace WlSdk\Wl\Resource\Schedule\Edit;

class EditDeleteResponseResourcePeriod
{
    /**
     * Last date of the period, in MySQL format. `null` if the period has no end date.
     *
     * @var string|null
     */
    public ?string $dt_end_date = null;

    /**
     * End time of the period, in MySQL format.
     *
     * @var string|null
     */
    public ?string $dt_end_time = null;

    /**
     * First date of the period, in MySQL format.
     *
     * @var string|null
     */
    public ?string $dt_start_date = null;

    /**
     * Start time of the period, in MySQL format.
     *
     * @var string|null
     */
    public ?string $dt_start_time = null;

    /**
     * Day of the week of the period. One of {@link \WlSdk\ADateWeekSid} constants.
     *
     * @var int|null
     */
    public ?int $i_day = null;

    /**
     * `true` if the asset is available in this period, `false` if it is unavailable.
     *
     * @var bool|null
     */
    public ?bool $is_work = null;

    /**
     * Key of the location of the period.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * Key of the asset of the period.
     *
     * @var string|null
     */
    public ?string $k_resource = null;

    /**
     * Key of the period.
     *
     * @var string|null
     */
    public ?string $k_resource_period = null;

    /**
     * Note of the period.
     *
     * @var string|null
     */
    public ?string $text_note = null;

    public function __construct(array $data)
    {
        $this->dt_end_date = isset($data['dt_end_date']) ? (string)$data['dt_end_date'] : null;
        $this->dt_end_time = isset($data['dt_end_time']) ? (string)$data['dt_end_time'] : null;
        $this->dt_start_date = isset($data['dt_start_date']) ? (string)$data['dt_start_date'] : null;
        $this->dt_start_time = isset($data['dt_start_time']) ? (string)$data['dt_start_time'] : null;
        $this->i_day = isset($data['i_day']) ? (int)$data['i_day'] : null;
        $this->is_work = isset($data['is_work']) ? (bool)$data['is_work'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->k_resource = isset($data['k_resource']) ? (string)$data['k_resource'] : null;
        $this->k_resource_period = isset($data['k_resource_period']) ? (string)$data['k_resource_period'] : null;
        $this->text_note = isset($data['text_note']) ? (string)$data['text_note'] : null;
    }
}
