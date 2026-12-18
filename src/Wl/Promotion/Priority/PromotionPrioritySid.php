<?php

namespace WlSdk\Wl\Promotion\Priority;

/**
 * Priorities in which order promotion should be applied to pay for the visit.
 *
 * Values:
 * - 3 (`HIGH`): High priority.
 * - 1 (`LOW`): Low priority.
 * - 2 (`MEDIUM`): Medium priority.
 */
class PromotionPrioritySid
{
    /** High priority. */
    public const HIGH = 3;

    /** Low priority. */
    public const LOW = 1;

    /** Medium priority. */
    public const MEDIUM = 2;
}
