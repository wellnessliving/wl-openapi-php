<?php

namespace WlSdk\Wl\Login\Type;

/**
 * System default client/member types.
 *
 * If user purchases any membership it becomes member.
 * If user purchases any pass it becomes client.
 *
 * Last ID: 3.
 *
 * Values:
 * - 1 (`ACTIVE`): Active client or member.
 * - 2 (`INACTIVE`): Inactive client or member.
 * - 3 (`PROSPECT`): Newcomer, who has not bought anything that can make him a regular client of the business.
 */
class SystemSid
{
    /** Active client or member. */
    public const ACTIVE = 1;

    /** Inactive client or member. */
    public const INACTIVE = 2;

    /** Newcomer, who has not bought anything that can make him a regular client of the business. */
    public const PROSPECT = 3;
}
