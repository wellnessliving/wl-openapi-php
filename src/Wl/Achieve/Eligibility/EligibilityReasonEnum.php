<?php

namespace WlSdk\Wl\Achieve\Eligibility;

/**
 * The reason a health-offer eligibility check returned not eligible (WL-95593).
 *
 * One reason is recorded with every not-eligible answer, so support and the funnel can tell why a client did not see
 * an offer. State and business-category reasons are kept apart on purpose (WL-95593, Part C, requirement 12).
 *
 * Values:
 * - 1 (`AGE_UNDER`): The account holder is below the offer policy's minimum age for their state.
 * - 2 (`AGE_UNKNOWN`): The account holder has no usable date of birth, so their age cannot be evaluated.
 * - 3 (`BUSINESS_NOT_PROVIDED`): An in-app request named no business the client is currently viewing.
 * - 4 (`BUSINESS_TOO_NEW`): The viewed business has not been a paying customer long enough for the offer policy.
 * - 5 (`CATEGORY_UNCLASSIFIED`): The viewed business has no classified category, so it cannot be on the allowlist.
 * - 6 (`CLIENT_NOT_FOUND`): No client record could be found for the request.
 * - 7 (`CONVERTED`): The client has already converted on the offer and is in the program.
 * - 8 (`DEPENDENCY_UNAVAILABLE`): A dependency the check needs was unavailable, so the answer is fail-closed.
 * - 9 (`ENTERPRISE_BUSINESS`): The offer policy excludes enterprise businesses and the viewed business is one.
 * - 10 (`EXPOSURE_LIMIT`): The client has been shown the offer as many times as the offer policy allows.
 * - 11 (`LINKED_PROFILE`): The request acts on behalf of a profile linked beneath the account holder, never eligible.
 * - 12 (`NOT_IN_NAMED_SCOPE`): The offer policy requires named-business scope and the viewed business is not in scope.
 * - 13 (`NOT_ON_ALLOWLIST`): The offer policy has a category allowlist and the viewed business is not on it.
 * - 14 (`NO_CONSENT`): A promotional send requires promotional-push consent and the client has not given it.
 * - 15 (`NO_MEMBERSHIP`): The client is a member of no business.
 * - 16 (`NO_TERMS`): The account holder has not accepted the current Achieve terms of use.
 * - 22 (`OFFER_DISABLED`): The offer is switched off: its policy's kill switch is off, so no client is eligible
 * (AH-9). Its value is 22,
 *   the next free number, and stays, because the identifier is recorded and returned; only its name sorts it here.
 * - 17 (`OUTSIDE_US`): The client's state is recorded but is outside the United States.
 * - 18 (`SLIDEOUT_CLOSED`): The client closed the slide-out for this offer within the offer policy's hidden period.
 * - 19 (`STATE_NOT_OPERATING`): The client's state is not on the offer policy's list of operating states.
 * - 20 (`STATE_UNKNOWN`): The client's state could not be determined from their record.
 * - 21 (`TYPE_EXCLUDED`): The viewed business is of a type on the offer policy's exclusion list.
 */
class EligibilityReasonEnum
{
    /** The account holder is below the offer policy's minimum age for their state. */
    public const AGE_UNDER = 1;

    /** The account holder has no usable date of birth, so their age cannot be evaluated. */
    public const AGE_UNKNOWN = 2;

    /** An in-app request named no business the client is currently viewing. */
    public const BUSINESS_NOT_PROVIDED = 3;

    /** The viewed business has not been a paying customer long enough for the offer policy. */
    public const BUSINESS_TOO_NEW = 4;

    /** The viewed business has no classified category, so it cannot be on the allowlist. */
    public const CATEGORY_UNCLASSIFIED = 5;

    /** No client record could be found for the request. */
    public const CLIENT_NOT_FOUND = 6;

    /** The client has already converted on the offer and is in the program. */
    public const CONVERTED = 7;

    /** A dependency the check needs was unavailable, so the answer is fail-closed. */
    public const DEPENDENCY_UNAVAILABLE = 8;

    /** The offer policy excludes enterprise businesses and the viewed business is one. */
    public const ENTERPRISE_BUSINESS = 9;

    /** The client has been shown the offer as many times as the offer policy allows. */
    public const EXPOSURE_LIMIT = 10;

    /** The request acts on behalf of a profile linked beneath the account holder, never eligible. */
    public const LINKED_PROFILE = 11;

    /** The offer policy requires named-business scope and the viewed business is not in scope. */
    public const NOT_IN_NAMED_SCOPE = 12;

    /** The offer policy has a category allowlist and the viewed business is not on it. */
    public const NOT_ON_ALLOWLIST = 13;

    /** A promotional send requires promotional-push consent and the client has not given it. */
    public const NO_CONSENT = 14;

    /** The client is a member of no business. */
    public const NO_MEMBERSHIP = 15;

    /** The account holder has not accepted the current Achieve terms of use. */
    public const NO_TERMS = 16;

    /** The offer is switched off: its policy's kill switch is off, so no client is eligible (AH-9). Its value is 22, */
    public const OFFER_DISABLED = 22;

    /** The client's state is recorded but is outside the United States. */
    public const OUTSIDE_US = 17;

    /** The client closed the slide-out for this offer within the offer policy's hidden period. */
    public const SLIDEOUT_CLOSED = 18;

    /** The client's state is not on the offer policy's list of operating states. */
    public const STATE_NOT_OPERATING = 19;

    /** The client's state could not be determined from their record. */
    public const STATE_UNKNOWN = 20;

    /** The viewed business is of a type on the offer policy's exclusion list. */
    public const TYPE_EXCLUDED = 21;
}
