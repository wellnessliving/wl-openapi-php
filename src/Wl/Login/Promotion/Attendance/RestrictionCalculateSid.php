<?php

namespace WlSdk\Wl\Login\Promotion\Attendance;

/**
 * Types of the attendance restrictions.
 *
 * Last used ID: 2.
 *
 * Values:
 * - 1 (`CALENDAR`): Based on calendar. Start of the period is always start of the week, month, year.
 *   End of the period is end of the week, month, year.
 * - 2 (`PAYMENT`): Based on membership payment periods.
 */
class RestrictionCalculateSid
{
    /** Based on calendar. Start of the period is always start of the week, month, year. */
    public const CALENDAR = 1;

    /** Based on membership payment periods. */
    public const PAYMENT = 2;
}
