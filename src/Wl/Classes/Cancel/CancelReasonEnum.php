<?php

namespace WlSdk\Wl\Classes\Cancel;

/**
 * Why the system cancelled a class session by itself, see CancelReason.
 *
 * A cancel by staff has no reason, so it has no case here.
 *
 * The reason is given to the clients of {@link \WlSdk\Wl\Mail\SendMail} in the data of the notification of a cancel,
 * so
 * the enumeration is in the SDK.
 *
 * Values:
 * - 1 (`LOW_ATTENDANCE`): Fewer clients were booked into the session than the minimum of the rule of the business or
 * of the class, when
 *   the system checked the session before its start.
 */
class CancelReasonEnum
{
    /** Fewer clients were booked into the session than the minimum of the rule of the business or of the class, when */
    public const LOW_ATTENDANCE = 1;
}
