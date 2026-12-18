<?php

namespace WlSdk\Wl\Promotion;

/**
 * Where clients can buy a purchase option online.
 *
 *
 *
 * Last used ID: 3.
 *
 * Values:
 * - 1 (`ANYWHERE`): Clients can buy the purchase option anywhere online.
 * - 3 (`BOOKING_ONLY`): Clients can buy the purchase option only during booking.
 * - 2 (`DIRECT_URL`): Clients can buy the purchase option only through its direct buy URL.
 */
class SaleWhereSid
{
    /** Clients can buy the purchase option anywhere online. */
    public const ANYWHERE = 1;

    /** Clients can buy the purchase option only during booking. */
    public const BOOKING_ONLY = 3;

    /** Clients can buy the purchase option only through its direct buy URL. */
    public const DIRECT_URL = 2;
}
