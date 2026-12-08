<?php

namespace WlSdk;

/**
 * List of rewards prize types.
 *
 * Last used ID: 8
 *
 * Values:
 * - 6 (`CUSTOM`): Award Custom Prize.
 * - 2 (`DISCOUNT`): Award Percentage or Flat Discounts on Items for Sale.
 * - 1 (`FREE_ITEM`): Award Free Classes/Appointments/Workshops/Enrollments/Events.
 * - 7 (`MEMBERSHIP`): Award Membership
 */
class RsRewardPrizeSid
{
    /** Award Custom Prize. */
    public const CUSTOM = 6;

    /** Award Percentage or Flat Discounts on Items for Sale. */
    public const DISCOUNT = 2;

    /** Award Free Classes/Appointments/Workshops/Enrollments/Events. */
    public const FREE_ITEM = 1;

    /** Award Membership */
    public const MEMBERSHIP = 7;
}
