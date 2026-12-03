<?php

namespace WlSdk\Wl\Schedule\Design;

/**
 * Staff name display options.
 *
 * Last used ID: 5
 *
 * Values:
 * - 3 (`FULL_FIRST_INITIAL_LAST_NAME`): Show initial first name and full last name staff.
 * - 1 (`FULL_FIRST_LAST_NAME`): Show full first and last name staff.
 * - 2 (`INITIAL_FIRST_FULL_LAST_NAME`): Show initial first name and full last name staff.
 * - 4 (`ONLY_FIST_NAME`): Show only first name staff.
 * - 5 (`POSITION`): Display job title instead staff member's name.
 */
class StaffNameSid
{
    /** Show initial first name and full last name staff. */
    public const FULL_FIRST_INITIAL_LAST_NAME = 3;

    /** Show full first and last name staff. */
    public const FULL_FIRST_LAST_NAME = 1;

    /** Show initial first name and full last name staff. */
    public const INITIAL_FIRST_FULL_LAST_NAME = 2;

    /** Show only first name staff. */
    public const ONLY_FIST_NAME = 4;

    /** Display job title instead staff member's name. */
    public const POSITION = 5;
}
