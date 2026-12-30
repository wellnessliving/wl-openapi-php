<?php

namespace WlSdk\Wl\Tuition;

/**
 * List of tuition statuses.
 *
 * Values:
 * - 1 (`IN_PROGRESS`): Tuition plan status - in progress right now.
 * - 2 (`CANCELLED`): Tuition plan status - cancelled.
 * - 3 (`COMPLETED`): Tuition plan status - completed.
 * - 5 (`UNDEFINED`): Tuition plan status - undefined.
 * - 4 (`UPCOMING`): Tuition plan status - upcoming.
 */
class TuitionPlanStatusEnum
{
    /** Tuition plan status - in progress right now. */
    public const IN_PROGRESS = 1;

    /** Tuition plan status - cancelled. */
    public const CANCELLED = 2;

    /** Tuition plan status - completed. */
    public const COMPLETED = 3;

    /** Tuition plan status - undefined. */
    public const UNDEFINED = 5;

    /** Tuition plan status - upcoming. */
    public const UPCOMING = 4;
}
