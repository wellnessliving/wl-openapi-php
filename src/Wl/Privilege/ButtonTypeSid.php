<?php

namespace WlSdk\Wl\Privilege;

/**
 * A list of buttons' apply to types.
 *
 * Values:
 * - 2 (`ALL`): Apply to all schedules.
 * - 3 (`CUSTOM`): Custom possibility to set for classes, appointments, enrollments and assets.
 * - 1 (`MY`): Apply to my schedules.
 */
class ButtonTypeSid
{
    /** Apply to all schedules. */
    public const ALL = 2;

    /** Custom possibility to set for classes, appointments, enrollments and assets. */
    public const CUSTOM = 3;

    /** Apply to my schedules. */
    public const MY = 1;
}
