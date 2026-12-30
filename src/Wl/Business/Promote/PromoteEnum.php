<?php

namespace WlSdk\Wl\Business\Promote;

/**
 * List of possible systems for promote.
 *
 * Values:
 * - 8 (`FIT_CIRCLE`): Promote to the program `FitCircle` of Explorer.
 *
 *   This promotion allows a location to offer its classes to small groups of clients who book together on Explorer.
 *   It can be on only while {@link \WlSdk\Wl\Business\Promote\PromoteEnum} is on for the location.
 * - 7 (`FIT_PASSPORT`): Promote to the program `FitPassport Discovery Pass` of Explorer.
 *
 *   This promotion allows a location to offer a free class to new clients who come through Explorer.
 *   It can be on only while {@link \WlSdk\Wl\Business\Promote\PromoteEnum} is on for the location.
 */
class PromoteEnum
{
    /** Promote to the program `FitCircle` of Explorer. */
    public const FIT_CIRCLE = 8;

    /** Promote to the program `FitPassport Discovery Pass` of Explorer. */
    public const FIT_PASSPORT = 7;
}
