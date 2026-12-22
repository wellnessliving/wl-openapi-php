<?php

namespace WlSdk\Wl\Explorer\Circle;

/**
 * A status of a seat of a pod of `FitCircle`.
 *
 * A released seat becomes a new row for the next member; the old row stays as the history, which the count of the
 * repeat members reads.
 *
 * Last used ID: 6.
 *
 * Values:
 * - 2 (`BOOKED`): The member booked the class of the pod.
 *
 *   Moves:
 *   - into {@link \WlSdk\Wl\Explorer\Circle\CircleSeatStatusEnum}, when the booking is cancelled
 *     .
 * - 3 (`DECLINED`): The member declined the seat, or used the re-roll.
 *
 *   Moves: none, the status is final.
 * - 4 (`EXPIRED`): The hold of the seat ran out before the member booked.
 *
 *   Moves: none, the status is final.
 * - 5 (`FAILED`): The booking failed: the class was full, or the member reached the cap of the classes of `FitCircle`
 * at the
 *   location .
 *
 *   Moves: none, the status is final.
 * - 6 (`LEFT`): The member cancelled the booking and left the pod.
 *
 *   Moves: none, the status is final.
 * - 1 (`OFFERED`): The seat is offered to the member, who may book it while the hold lasts.
 *
 *   Moves:
 *   - into {@link \WlSdk\Wl\Explorer\Circle\CircleSeatStatusEnum}, when the member books the class
 *     ;
 *   - into {@link \WlSdk\Wl\Explorer\Circle\CircleSeatStatusEnum}, when the member declines the seat or uses the
 * re-roll
 *     ;
 *   - into {@link \WlSdk\Wl\Explorer\Circle\CircleSeatStatusEnum}, when the hold runs out , the
 *     pod closes , or the user is merged into another one
 *     ;
 *   - into {@link \WlSdk\Wl\Explorer\Circle\CircleSeatStatusEnum}, when the booking fails .
 */
class CircleSeatStatusEnum
{
    /** The member booked the class of the pod. */
    public const BOOKED = 2;

    /** The member declined the seat, or used the re-roll. */
    public const DECLINED = 3;

    /** The hold of the seat ran out before the member booked. */
    public const EXPIRED = 4;

    /** The booking failed: the class was full, or the member reached the cap of the classes of `FitCircle` at the */
    public const FAILED = 5;

    /** The member cancelled the booking and left the pod. */
    public const LEFT = 6;

    /** The seat is offered to the member, who may book it while the hold lasts. */
    public const OFFERED = 1;
}
