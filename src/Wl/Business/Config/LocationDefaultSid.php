<?php

namespace WlSdk\Wl\Business\Config;

/**
 * Actual only for staff's account view when staff members must select a location at checkout
 * .
 * Location to be selected in the online store by default.
 * It is used in Setup -> Store configuration -> Store Settings.
 *
 * Last used id: 3.
 *
 * Values:
 * - 1 (`BLANK`): No location is selected by default.
 * - 3 (`CLIENT`): The client's home location is selected by default.
 * - 2 (`STAFF`): The staff's home location is selected by default.
 */
class LocationDefaultSid
{
    /** No location is selected by default. */
    public const BLANK = 1;

    /** The client's home location is selected by default. */
    public const CLIENT = 3;

    /** The staff's home location is selected by default. */
    public const STAFF = 2;
}
