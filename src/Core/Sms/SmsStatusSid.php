<?php

namespace WlSdk\Core\Sms;

/**
 * A list of SMS status.
 *
 * Last used id: 9
 *
 * Values:
 * - 7 (`CANCELLED`): SMS that was previously {@link \WlSdk\Core\Sms\SmsStatusSid} and then cancelled.
 * - 8 (`DELIVERED`): SMS has been sent, and confirmed as received by the recipient handset.
 * - 1 (`FAILED`): SMS was never sent - an error occurred at the time of sending.
 * - 4 (`FUTURE`): SMS is scheduled internally to be sent at a later date.
 * - 2 (`PENDING`): SMS is currently pending being sent.
 * - 5 (`SCHEDULED`): SMS is scheduled with the external SMS provider to be sent at a later date.
 * - 3 (`SENT`): SMS has been sent.
 * - 9 (`UNDELIVERED`): SMS has been sent, but the carrier has reported that it was not delivered.
 * - 6 (`UNKNOWN`): Unknown status.
 */
class SmsStatusSid
{
    /** SMS that was previously {@link \WlSdk\Core\Sms\SmsStatusSid} and then cancelled. */
    public const CANCELLED = 7;

    /** SMS has been sent, and confirmed as received by the recipient handset. */
    public const DELIVERED = 8;

    /** SMS was never sent - an error occurred at the time of sending. */
    public const FAILED = 1;

    /** SMS is scheduled internally to be sent at a later date. */
    public const FUTURE = 4;

    /** SMS is currently pending being sent. */
    public const PENDING = 2;

    /** SMS is scheduled with the external SMS provider to be sent at a later date. */
    public const SCHEDULED = 5;

    /** SMS has been sent. */
    public const SENT = 3;

    /** SMS has been sent, but the carrier has reported that it was not delivered. */
    public const UNDELIVERED = 9;

    /** Unknown status. */
    public const UNKNOWN = 6;
}
