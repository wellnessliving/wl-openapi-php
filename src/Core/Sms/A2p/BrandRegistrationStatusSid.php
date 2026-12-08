<?php

namespace WlSdk\Core\Sms\A2p;

/**
 * Brand Registration status for A2P10DLC registration.
 *
 * Last used id: 10.
 *
 * Values:
 * - 8 (`DELETED`): Brand registration was deleted.
 * - 1 (`NOT_SUBMITTED`): Brand registration has not yet been submitted.
 * - 2 (`PENDING`): Brand registration has been submitted and is pending approval.
 * - 9 (`PENDING_OTP_VERIFICATION`): Brand registration is approved, but is now pending OTP verification.
 *   This status only occurs for starter campaigns.
 * - 4 (`REGISTERED`): Brand registration has been submitted and approved.
 * - 5 (`REJECTED_CUSTOMER_PROFILE`): Brand registration has been rejected - problem with customer profile.
 * - 7 (`REJECTED_TRUST_PRODUCT`): Brand registration has been rejected - problem with trust product.
 * - 3 (`REVIEW`): Brand registration is under manual third-party review.
 * - 10 (`SUSPENDED`): Brand is suspended.
 * - 6 (`UNKNOWN`): Status is unknown.
 */
class BrandRegistrationStatusSid
{
    /** Brand registration was deleted. */
    public const DELETED = 8;

    /** Brand registration has not yet been submitted. */
    public const NOT_SUBMITTED = 1;

    /** Brand registration has been submitted and is pending approval. */
    public const PENDING = 2;

    /** Brand registration is approved, but is now pending OTP verification. */
    public const PENDING_OTP_VERIFICATION = 9;

    /** Brand registration has been submitted and approved. */
    public const REGISTERED = 4;

    /** Brand registration has been rejected - problem with customer profile. */
    public const REJECTED_CUSTOMER_PROFILE = 5;

    /** Brand registration has been rejected - problem with trust product. */
    public const REJECTED_TRUST_PRODUCT = 7;

    /** Brand registration is under manual third-party review. */
    public const REVIEW = 3;

    /** Brand is suspended. */
    public const SUSPENDED = 10;

    /** Status is unknown. */
    public const UNKNOWN = 6;
}
