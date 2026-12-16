<?php

namespace WlSdk\Wl\Holiday;

/**
 * The quick filters of the list of the closed days of a business.
 *
 * Last used ID: 3.
 *
 * Values:
 * - 1 (`ALL`): Every closed day of the business.
 * - 3 (`PAST`): The closed days that ended before today in the time zone of the business.
 * - 2 (`UPCOMING`): The closed days that end today or later in the time zone of the business, those that are running
 * now included.
 */
class HolidayListFilterEnum
{
    /** Every closed day of the business. */
    public const ALL = 1;

    /** The closed days that ended before today in the time zone of the business. */
    public const PAST = 3;

    /** The closed days that end today or later in the time zone of the business, those that are running now included. */
    public const UPCOMING = 2;
}
