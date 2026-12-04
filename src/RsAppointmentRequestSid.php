<?php

namespace WlSdk;

/**
 * States of the requests for appointments.
 *
 * Last used ID: 5
 *
 * Values:
 * - 1 (`APPROVE`): Request is approved.
 * - 5 (`CANCEL`): Request is cancelled.
 * - 2 (`DENY`): Request is denied.
 * - 4 (`NONE`): Not requested.
 * - 3 (`WAIT`): Wait for approve or deny.
 */
class RsAppointmentRequestSid
{
    /** Request is approved. */
    public const APPROVE = 1;

    /** Request is cancelled. */
    public const CANCEL = 5;

    /** Request is denied. */
    public const DENY = 2;

    /** Not requested. */
    public const NONE = 4;

    /** Wait for approve or deny. */
    public const WAIT = 3;
}
