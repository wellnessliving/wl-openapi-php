<?php

namespace WlSdk\Wl\Business\Integration;

/**
 * A business integration SID class.
 *
 * Last used ID: 5.
 *
 * Values:
 * - 5 (`CENTRED`): CENTRED integration.
 * - 1 (`CLASS_PASS`): Class pass integration.
 *
 *   If value of this constant is changed you must change the triggers:
 *     - `\Wl\ClassPass\BusinessNumberBusinessDeleteTrigger.sql`
 *     - `\Wl\ClassPass\BusinessNumberBusinessInsertTrigger.sql`
 *     - `\Wl\ClassPass\BusinessNumberBusinessUpdateTrigger.sql`
 *     - `\Wl\ClassPass\BusinessNumberBusinessIntegrationDeleteTrigger.sql`
 *     - `\Wl\ClassPass\BusinessNumberBusinessIntegrationInsertTrigger.sql`
 *     - `\Wl\ClassPass\BusinessNumberBusinessIntegrationUpdateTrigger.sql`
 * - 3 (`GOOGLE_RESERVE`): Reserve with google.
 * - 4 (`GYM_PASS`): Gym pass integration.
 * - 2 (`WELLNESSLIVING`): Mind Body, YFPassport and Fight2Fitness integration.
 */
class Sid
{
    /** CENTRED integration. */
    public const CENTRED = 5;

    /** Class pass integration. */
    public const CLASS_PASS = 1;

    /** Reserve with google. */
    public const GOOGLE_RESERVE = 3;

    /** Gym pass integration. */
    public const GYM_PASS = 4;

    /** Mind Body, YFPassport and Fight2Fitness integration. */
    public const WELLNESSLIVING = 2;
}
