<?php

namespace WlSdk\Wl\Report\Filter\GiftCard\Redemption;

/**
 * Redemption status of the gift card.
 *
 * Values:
 * - 3 (`DEACTIVATED`): Redemption date is null and is not active.
 * - 4 (`EXPIRED`): Redemption date is null and end date is before today.
 * - 5 (`NOT_REDEEMED`): Redemption date is null and end date is today or after.
 * - 1 (`REDEEMED`): Redemption date is not null.
 */
class CouponStatusSid
{
    /** Redemption date is null and is not active. */
    public const DEACTIVATED = 3;

    /** Redemption date is null and end date is before today. */
    public const EXPIRED = 4;

    /** Redemption date is null and end date is today or after. */
    public const NOT_REDEEMED = 5;

    /** Redemption date is not null. */
    public const REDEEMED = 1;
}
