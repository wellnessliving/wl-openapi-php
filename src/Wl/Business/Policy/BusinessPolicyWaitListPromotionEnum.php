<?php

namespace WlSdk\Wl\Business\Policy;

/**
 * Wait List promotion setting.
 *
 * Values:
 * - 1 (`AUTOMATIC_PROMOTION`): Clients are promoted automatically in the order they joined the wait list.
 * - 2 (`FASTEST_RESPONSE`): All clients are notified at once. The first to confirm is promoted.
 *   A pending offer does not reserve the spot: any client can book an open spot directly.
 * - 3 (`PRIORITY_CONFIRMATION`): Clients are notified in the order they joined the wait list and must confirm.
 */
class BusinessPolicyWaitListPromotionEnum
{
    /** Clients are promoted automatically in the order they joined the wait list. */
    public const AUTOMATIC_PROMOTION = 1;

    /** All clients are notified at once. The first to confirm is promoted. */
    public const FASTEST_RESPONSE = 2;

    /** Clients are notified in the order they joined the wait list and must confirm. */
    public const PRIORITY_CONFIRMATION = 3;
}
