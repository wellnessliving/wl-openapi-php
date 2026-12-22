<?php

namespace WlSdk\Wl\Explorer\Circle;

/**
 * A status of a pod of `FitCircle`: a small group of members for one class session
 * .
 *
 * Last used ID: 4.
 *
 * Values:
 * - 2 (`BOOKED`): The group runs: the least number of members for a pod  or more booked the
 *   class. Set at the booking that reaches that number before the close of the online booking, or by the close
 *   itself, and kept after the close whoever leaves, so a pod that runs may have fewer booked seats then. The free
 *   seats are still offered up to the greatest number of members for a pod .
 *
 *   Moves:
 *   - into {@link \WlSdk\Wl\Explorer\Circle\CirclePodStatusEnum}, when a cancel before the close of the online booking
 * leaves fewer
 *     booked seats than the least number of members for a pod ;
 *   - into {@link \WlSdk\Wl\Explorer\Circle\CirclePodStatusEnum}, when the class has taken place
 *     .
 * - 4 (`CANCELLED`): Fewer than the least number of members for a pod  booked when the online
 *   booking of the class closed.
 *
 *   Moves: none, the status is final.
 * - 3 (`COMPLETED`): The class took place.
 *
 *   Moves: none, the status is final.
 * - 1 (`MATCHED`): The pod is made and its seats are offered.
 *
 *   Moves:
 *   - into {@link \WlSdk\Wl\Explorer\Circle\CirclePodStatusEnum}, at the booking that reaches the least number of
 * members for a pod
 *      before the close of the online booking
 *     , or at the close with that many booked seats
 *     ;
 *   - into {@link \WlSdk\Wl\Explorer\Circle\CirclePodStatusEnum}, at the close with fewer booked seats
 *     .
 */
class CirclePodStatusEnum
{
    /** The group runs: the least number of members for a pod  or more booked the */
    public const BOOKED = 2;

    /** Fewer than the least number of members for a pod  booked when the online */
    public const CANCELLED = 4;

    /** The class took place. */
    public const COMPLETED = 3;

    /** The pod is made and its seats are offered. */
    public const MATCHED = 1;
}
