<?php

namespace WlSdk\Wl\Achieve\Eligibility;

/**
 * The reason a health-offer eligibility check returned not eligible (WL-95593).
 *
 * One reason is given with every not-eligible answer. The reasons of the policy of an offer (the operating states, the
 * category and the type of the business and the like) belong to the Offer Manager. The numbers 4, 5, 7, 9, 10, 12, 13,
 * 14, 18, 19, 21 and 22 were given to such reasons here before 2026-12-29 and are not used again. Neither is 8, which
 * stood
 * for a rule that could not run: that is an error now and not a reason.
 *
 * Values:
 * - 1 (`AGE_UNDER`): The account holder is below the age of majority of their state.
 * - 2 (`AGE_UNKNOWN`): The account holder has no usable date of birth, so their age cannot be evaluated.
 * - 3 (`BUSINESS_NOT_PROVIDED`): An in-app request named no business the client is currently viewing.
 * - 6 (`CLIENT_NOT_FOUND`): No client record could be found for the request.
 * - 11 (`LINKED_PROFILE`): The request acts on behalf of a profile linked beneath the account holder, never eligible.
 * - 15 (`NO_MEMBERSHIP`): The client is a member of no business.
 * - 16 (`NO_TERMS`): The account holder has not accepted the current Achieve terms of use.
 * - 17 (`OUTSIDE_US`): The client's state is recorded but is outside the United States, or the server that answers is.
 * - 20 (`STATE_UNKNOWN`): The client's state could not be determined from their record.
 */
class EligibilityReasonEnum
{
    /** The account holder is below the age of majority of their state. */
    public const AGE_UNDER = 1;

    /** The account holder has no usable date of birth, so their age cannot be evaluated. */
    public const AGE_UNKNOWN = 2;

    /** An in-app request named no business the client is currently viewing. */
    public const BUSINESS_NOT_PROVIDED = 3;

    /** No client record could be found for the request. */
    public const CLIENT_NOT_FOUND = 6;

    /** The request acts on behalf of a profile linked beneath the account holder, never eligible. */
    public const LINKED_PROFILE = 11;

    /** The client is a member of no business. */
    public const NO_MEMBERSHIP = 15;

    /** The account holder has not accepted the current Achieve terms of use. */
    public const NO_TERMS = 16;

    /** The client's state is recorded but is outside the United States, or the server that answers is. */
    public const OUTSIDE_US = 17;

    /** The client's state could not be determined from their record. */
    public const STATE_UNKNOWN = 20;
}
