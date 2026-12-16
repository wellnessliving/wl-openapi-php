<?php

namespace WlSdk\Wl\Holiday;

/**
 * The sorts of the list of the closed days of a business, one a column of the list.
 *
 * Last used ID: 6.
 *
 * Values:
 * - 5 (`CREATE`): By the name of the staff member who added the closed day, then by the date when it was added.
 * - 6 (`EDIT`): By the name of the staff member who saved the closed day last, then by the date of that save. The
 * closed days
 *   that were never saved again go first in the ascending order.
 * - 3 (`END`): By the last date of the closed day.
 * - 4 (`LOCATION`): By the locations of the closed day: the closed days of all the locations first, then by the names
 * of the
 *   locations in alphabetical order.
 * - 2 (`START`): By the first date of the closed day.
 * - 1 (`TITLE`): By the message of the closed day, the case of the letters ignored.
 */
class HolidayListSortEnum
{
    /** By the name of the staff member who added the closed day, then by the date when it was added. */
    public const CREATE = 5;

    /** By the name of the staff member who saved the closed day last, then by the date of that save. The closed days */
    public const EDIT = 6;

    /** By the last date of the closed day. */
    public const END = 3;

    /** By the locations of the closed day: the closed days of all the locations first, then by the names of the */
    public const LOCATION = 4;

    /** By the first date of the closed day. */
    public const START = 2;

    /** By the message of the closed day, the case of the letters ignored. */
    public const TITLE = 1;
}
