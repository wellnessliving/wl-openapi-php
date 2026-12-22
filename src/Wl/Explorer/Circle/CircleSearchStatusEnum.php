<?php

namespace WlSdk\Wl\Explorer\Circle;

/**
 * A status of a search of `FitCircle`: a record "this member wants a pod".
 *
 * Last used ID: 4.
 *
 * Values:
 * - 3 (`EXPIRED`): The search ran out: its time passed , or no fitting class is
 *   left. The member gets "No match yet".
 *
 *   Moves: none, the status is final.
 * - 2 (`MATCHED`): The member was put into a pod.
 *
 *   Moves: none, the status is final: a member who leaves the pod gets a new search
 *   .
 * - 1 (`OPEN`): The search waits for a pod.
 *
 *   Moves:
 *   - into {@link \WlSdk\Wl\Explorer\Circle\CircleSearchStatusEnum}, when it runs out ;
 *   - into {@link \WlSdk\Wl\Explorer\Circle\CircleSearchStatusEnum}, when the matching or the backfill puts the member
 * into a pod
 *     ;
 *   - into {@link \WlSdk\Wl\Explorer\Circle\CircleSearchStatusEnum}, when the member stops it
 *     , or the user is merged into another one
 *     .
 * - 4 (`STOPPED`): The member stopped the search.
 *
 *   Moves: none, the status is final.
 */
class CircleSearchStatusEnum
{
    /** The search ran out: its time passed , or no fitting class is */
    public const EXPIRED = 3;

    /** The member was put into a pod. */
    public const MATCHED = 2;

    /** The search waits for a pod. */
    public const OPEN = 1;

    /** The member stopped the search. */
    public const STOPPED = 4;
}
