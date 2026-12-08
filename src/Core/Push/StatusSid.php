<?php

namespace WlSdk\Core\Push;

/**
 * List of statuses of push notification.
 *
 * Last ID: 4.
 *
 * Values:
 * - 3 (`FAIL`): Push-notification was not sent because of an error.
 *   This state set if sending of push notification fails for all devices.
 * - 4 (`FUTURE`): Push-notification is scheduled on the future.
 * - 1 (`PENDING`): Push-notification is pending.
 *   This is initial state of the push notification it set to history before actual sending.
 *   After sending push notification
 *   state should be changed to {@link \WlSdk\Core\Push\StatusSid} or {@link \WlSdk\Core\Push\StatusSid}.
 * - 2 (`SUCCESS`): Push-notification was sent successfully.
 *   This state set if sending of push notification success at least for one device.
 */
class StatusSid
{
    /** Push-notification was not sent because of an error. */
    public const FAIL = 3;

    /** Push-notification is scheduled on the future. */
    public const FUTURE = 4;

    /** Push-notification is pending. */
    public const PENDING = 1;

    /** Push-notification was sent successfully. */
    public const SUCCESS = 2;
}
