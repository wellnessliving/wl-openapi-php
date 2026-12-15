<?php

namespace WlSdk\Wl\Achieve\Eligibility;

/**
 * Where a health-offer eligibility answer will be used (WL-95593).
 *
 * The placement changes which suppression rules apply: the slide-out-closed period applies to the slide-out only
 * (Part E, requirement 1), promotional-push consent applies to a promotional send only (Part E, requirement 2), and
 * the home-page card is persistent with no exposure limit.
 *
 * Values:
 * - 1 (`HOME_CARD`): The persistent card under the client's bookings on the Achieve home page.
 * - 2 (`PROMOTIONAL_SEND`): A promotional send (a push notification), with no business the client is currently
 * viewing.
 * - 3 (`SLIDE_OUT`): The slide-out shown over the booking confirmation after a booking.
 */
class EligibilityPlacementEnum
{
    /** The persistent card under the client's bookings on the Achieve home page. */
    public const HOME_CARD = 1;

    /** A promotional send (a push notification), with no business the client is currently viewing. */
    public const PROMOTIONAL_SEND = 2;

    /** The slide-out shown over the booking confirmation after a booking. */
    public const SLIDE_OUT = 3;
}
