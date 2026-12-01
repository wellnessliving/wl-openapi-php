<?php

namespace WlSdk\Wl\Mail\Domain;

/**
 * Types of domain tokens.
 *
 * Last used ID: 2.
 *
 * Values:
 * - 1 (`CNAME`): Dkim token.
 * - 2 (`TXT`): Verification token.
 */
class DomainTokenTypeSid
{
    /** Dkim token. */
    public const CNAME = 1;

    /** Verification token. */
    public const TXT = 2;
}
