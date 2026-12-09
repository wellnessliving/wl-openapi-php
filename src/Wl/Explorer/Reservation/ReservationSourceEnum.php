<?php

namespace WlSdk\Wl\Explorer\Reservation;

/**
 * Source of a reservation that a client made through the application of Explorer.
 *
 * Last used ID: 3.
 *
 * Values:
 * - 1 (`DISCOVERY_PASS`): The visit is paid by the program `FitPassport Discovery Pass`.
 * - 2 (`FIT_CIRCLE`): The visit is paid by the program `FitCircle`.
 * - 3 (`PAY_PER_CLASS`): The visit is paid in the ordinary way, as a single class.
 */
class ReservationSourceEnum
{
    /** The visit is paid by the program `FitPassport Discovery Pass`. */
    public const DISCOVERY_PASS = 1;

    /** The visit is paid by the program `FitCircle`. */
    public const FIT_CIRCLE = 2;

    /** The visit is paid in the ordinary way, as a single class. */
    public const PAY_PER_CLASS = 3;
}
