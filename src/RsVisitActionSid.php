<?php

namespace WlSdk;

/**
 * Manages types of users action.
 *
 * Values:
 * - 3 (`PENDING`): User action undefined and must be set manually.
 * - 2 (`TRUANCY`): User no show on visit.
 * - 1 (`VISIT`): User made visit.
 */
class RsVisitActionSid
{
    /** User action undefined and must be set manually. */
    public const PENDING = 3;

    /** User no show on visit. */
    public const TRUANCY = 2;

    /** User made visit. */
    public const VISIT = 1;
}
