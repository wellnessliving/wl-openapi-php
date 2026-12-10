<?php

namespace WlSdk\Wl\Schedule\ScheduleList\StaffApp;

class ScheduleListByTokenGetResponseScheduleSeries
{
    /**
     * The days of the week, sorted, one of {@link \WlSdk\ADateWeekSid} each.
     * For a weekly series, the days of the series.
     * For a monthly series by the day of the week, the day of the week of the first session.
     * Empty for the others.
     *
     * @var int[]|null
     */
    public ?array $a_week = null;

    /**
     * The local date of the last session of the series that is booked and not cancelled.
     * A session of a denied request is not counted. Empty if there is no such session.
     *
     * @var string|null
     */
    public ?string $dl_booked_end = null;

    /**
     * The local date when the series ends.
     * For a series with an end date, this date.
     * For a series of a number of sessions, the date of the last of these sessions.
     * Empty for an ongoing series, and when the date can not be found.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * The day of the month of a monthly series by the date. `0` for the others.
     *
     * @var int|null
     */
    public ?int $i_day_month = null;

    /**
     * How many `id_period` units are between two repeats.
     *
     * @var int|null
     */
    public ?int $i_period = null;

    /**
     * The number of the week in the month of a monthly series by the day of the week:
     * from `1` to `4`, or `-1` for the last week. `0` for the others.
     *
     * @var int|null
     */
    public ?int $i_week_month = null;

    /**
     * How the series ends. One of {@link \WlSdk\RsRepeatEndSid}.
     *
     * @var int|null
     * @see \WlSdk\RsRepeatEndSid
     */
    public ?int $id_end = null;

    /**
     * The unit of the repeat. One of {@link \WlSdk\ADurationSid}: day, week, month or year.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_period = null;

    /**
     * `true` for a monthly series by the date, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_month = null;

    /**
     * `true` if the series is not booked to its end: it is stopped, nothing is booked,
     * an ongoing series is booked less than 30 days ahead, a series of a number of sessions is booked
     * before `dl_end`, or a series with an end date is booked before its last planned session.
     * `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_partial = null;

    /**
     * `true` if an ongoing series that is not cancelled can not be continued: its appointment type is
     * deleted, or its staff member is removed. `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_stopped = null;

    public function __construct(array $data)
    {
        $this->a_week = isset($data['a_week']) ? (array)$data['a_week'] : null;
        $this->dl_booked_end = isset($data['dl_booked_end']) ? (string)$data['dl_booked_end'] : null;
        $this->dl_end = isset($data['dl_end']) ? (string)$data['dl_end'] : null;
        $this->i_day_month = isset($data['i_day_month']) ? (int)$data['i_day_month'] : null;
        $this->i_period = isset($data['i_period']) ? (int)$data['i_period'] : null;
        $this->i_week_month = isset($data['i_week_month']) ? (int)$data['i_week_month'] : null;
        $this->id_end = isset($data['id_end']) ? (int)$data['id_end'] : null;
        $this->id_period = isset($data['id_period']) ? (int)$data['id_period'] : null;
        $this->is_month = isset($data['is_month']) ? (bool)$data['is_month'] : null;
        $this->is_partial = isset($data['is_partial']) ? (bool)$data['is_partial'] : null;
        $this->is_stopped = isset($data['is_stopped']) ? (bool)$data['is_stopped'] : null;
    }
}
