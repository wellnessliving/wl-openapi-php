<?php

namespace WlSdk\Wl\Visit;

/**
 * List foreign sites that can pay for visits.
 *
 * Last used ID: 4.
 *
 * Values:
 * - 1 (`CLASSPASS`): Class Pass.
 * - 4 (`FITCIRCLE`): `FitCircle`.
 * - 3 (`FITPASSPORT`): `FitPassport Discovery Pass`.
 * - 2 (`GYMPASS`): Gym Pass.
 */
class PassProspectSid
{
    /** Class Pass. */
    public const CLASSPASS = 1;

    /** `FitCircle`. */
    public const FITCIRCLE = 4;

    /** `FitPassport Discovery Pass`. */
    public const FITPASSPORT = 3;

    /** Gym Pass. */
    public const GYMPASS = 2;
}
