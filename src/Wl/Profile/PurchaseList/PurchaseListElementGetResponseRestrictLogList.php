<?php

namespace WlSdk\Wl\Profile\PurchaseList;

class PurchaseListElementGetResponseRestrictLogList
{
    /**
     * The last day of the period, a local date in MySQL format, for example `2026-12-31`.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * The first day of the period, a local date in MySQL format, for example `2026-12-01`.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * The number of visits added for the period according to the number of its active days. Minutes where
     * `sid_limit_unit` counts time, as are `i_rollup`, `i_rollup_total` and `i_use`.
     *
     * @var int|null
     */
    public ?int $i_add = null;

    /**
     * The number of active days of the period: the days of the period that are not on hold.
     *
     * @var int|null
     */
    public ?int $i_day_active = null;

    /**
     * The total number of days of the period.
     *
     * @var int|null
     */
    public ?int $i_day_total = null;

    /**
     * The number of visits of the period that can be rolled over to the next period.
     *
     * @var int|null
     */
    public ?int $i_rollup = null;

    /**
     * The accumulated number of rolled-over visits at the start of the period.
     *
     * @var int|null
     */
    public ?int $i_rollup_total = null;

    /**
     * The number of visits used in the period.
     *
     * @var int|null
     */
    public ?int $i_use = null;

    /**
     * `true` if the period has days on hold: `i_day_total` is greater than `i_day_active`. `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_hold = null;

    /**
     * `true` if today's date is within the period. `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_today = null;

    public function __construct(array $data)
    {
        $this->dl_end = isset($data['dl_end']) ? (string)$data['dl_end'] : null;
        $this->dl_start = isset($data['dl_start']) ? (string)$data['dl_start'] : null;
        $this->i_add = isset($data['i_add']) ? (int)$data['i_add'] : null;
        $this->i_day_active = isset($data['i_day_active']) ? (int)$data['i_day_active'] : null;
        $this->i_day_total = isset($data['i_day_total']) ? (int)$data['i_day_total'] : null;
        $this->i_rollup = isset($data['i_rollup']) ? (int)$data['i_rollup'] : null;
        $this->i_rollup_total = isset($data['i_rollup_total']) ? (int)$data['i_rollup_total'] : null;
        $this->i_use = isset($data['i_use']) ? (int)$data['i_use'] : null;
        $this->is_hold = isset($data['is_hold']) ? (bool)$data['is_hold'] : null;
        $this->is_today = isset($data['is_today']) ? (bool)$data['is_today'] : null;
    }
}
