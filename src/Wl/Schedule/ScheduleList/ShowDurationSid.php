<?php

namespace WlSdk\Wl\Schedule\ScheduleList;

/**
 * List of types to show duration.
 *
 * Last used ID: 3
 *
 * Values:
 * - 1 (`HOURS`): Duration will be showed in hours.
 * - 2 (`HOURS_MINUTES`): Duration will be showed in format hh:mm.
 * - 3 (`MINUTES`): Duration will be showed in minutes.
 */
class ShowDurationSid
{
    /** Duration will be showed in hours. */
    public const HOURS = 1;

    /** Duration will be showed in format hh:mm. */
    public const HOURS_MINUTES = 2;

    /** Duration will be showed in minutes. */
    public const MINUTES = 3;
}
