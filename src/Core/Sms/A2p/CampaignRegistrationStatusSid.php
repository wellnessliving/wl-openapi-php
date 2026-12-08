<?php

namespace WlSdk\Core\Sms\A2p;

/**
 * Campaign Registration status for A2P10DLC registration.
 *
 * Last used id: 7.
 *
 * Values:
 * - 6 (`DELETED`): Campaign registration was deleted.
 * - 1 (`NOT_SUBMITTED`): Campaign registration has not yet been submitted.
 * - 2 (`PENDING`): Campaign registration has been submitted and is pending approval.
 * - 3 (`REGISTERED`): Campaign registration has been submitted and approved.
 * - 4 (`REJECTED`): Campaign registration has been rejected.
 * - 7 (`SUSPENDED`): Campaign is suspended.
 * - 5 (`UNKNOWN`): Status is unknown.
 */
class CampaignRegistrationStatusSid
{
    /** Campaign registration was deleted. */
    public const DELETED = 6;

    /** Campaign registration has not yet been submitted. */
    public const NOT_SUBMITTED = 1;

    /** Campaign registration has been submitted and is pending approval. */
    public const PENDING = 2;

    /** Campaign registration has been submitted and approved. */
    public const REGISTERED = 3;

    /** Campaign registration has been rejected. */
    public const REJECTED = 4;

    /** Campaign is suspended. */
    public const SUSPENDED = 7;

    /** Status is unknown. */
    public const UNKNOWN = 5;
}
