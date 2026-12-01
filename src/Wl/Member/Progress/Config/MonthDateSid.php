<?php

namespace WlSdk\Wl\Member\Progress\Config;

/**
 * Available options for the day of the month when the frequency period starts.
 *
 * Last used ID: 5.
 *
 * Values:
 * - 4 (`END`): Starts on the last day of the month.
 * - 1 (`INITIAL`): Starts on initial progress log.
 * - 3 (`MIDDLE`): Starts on the middle of the month.
 * - 5 (`SPECIFIC`): Starts on specific day of the month.
 * - 2 (`START`): Starts on the first day of the month.
 */
class MonthDateSid
{
    /** Starts on the last day of the month. */
    public const END = 4;

    /** Starts on initial progress log. */
    public const INITIAL = 1;

    /** Starts on the middle of the month. */
    public const MIDDLE = 3;

    /** Starts on specific day of the month. */
    public const SPECIFIC = 5;

    /** Starts on the first day of the month. */
    public const START = 2;
}
