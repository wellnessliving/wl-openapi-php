<?php

namespace WlSdk\Wl\Sms\A2p;

/**
 * Registration status for Twilio A2P10DLC registration.
 *
 * Last used id: 8.
 *
 * Values:
 * - 3 (`DATE_LOOMING`): A2P10DLC registration is required for this business on a certain date.
 *   Happens for businesses in the US that were clients before the A2P10DLC registration was released.
 * - 4 (`DATE_OVERDUE`): A2P10DLC registration is required for this business on a certain date, and that date has
 * passed.
 * - 1 (`NOT_REQUIRED`): A2P10DLC registration is not required for this business.
 *   Usually means the business is outside the US.
 * - 5 (`PENDING`): A2P10DLC registration has been submitted and is pending approval.
 * - 6 (`REGISTERED`): A2P10DLC registration has been submitted and approved.
 * - 7 (`REJECTED`): A2P10DLC registration was rejected and needs to be resubmitted.
 * - 2 (`REQUIRED`): A2P10DLC registration is required for this business.
 *   Happens for businesses in the US that became clients after the A2P10DLC registration was released.
 * - 8 (`SUSPENDED`): A2P10DLC registration was suspended and needs to be rectified with Twilio support.
 */
class RegistrationStatusSid
{
    /** A2P10DLC registration is required for this business on a certain date. */
    public const DATE_LOOMING = 3;

    /** A2P10DLC registration is required for this business on a certain date, and that date has passed. */
    public const DATE_OVERDUE = 4;

    /** A2P10DLC registration is not required for this business. */
    public const NOT_REQUIRED = 1;

    /** A2P10DLC registration has been submitted and is pending approval. */
    public const PENDING = 5;

    /** A2P10DLC registration has been submitted and approved. */
    public const REGISTERED = 6;

    /** A2P10DLC registration was rejected and needs to be resubmitted. */
    public const REJECTED = 7;

    /** A2P10DLC registration is required for this business. */
    public const REQUIRED = 2;

    /** A2P10DLC registration was suspended and needs to be rectified with Twilio support. */
    public const SUSPENDED = 8;
}
