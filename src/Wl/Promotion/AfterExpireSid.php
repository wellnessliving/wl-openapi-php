<?php

namespace WlSdk\Wl\Promotion;

/**
 * List of actions that can be done when promotion expires.
 *
 * Last used ID: 5
 *
 * Values:
 * - 3 (`CONVERT`): After expiration promotion will be converted.
 * - 1 (`NONE`): After expiration does nothing.
 * - 4 (`PACKAGE_RENEW`): After expiration package will be auto-renewed.
 * - 5 (`PACKAGE_RENEW_CANCEL`): After expiration package will be auto-renewed and current contents will be cancelled.
 * - 2 (`RENEW`): After expiration promotion will be auto-renewed.
 */
class AfterExpireSid
{
    /** After expiration promotion will be converted. */
    public const CONVERT = 3;

    /** After expiration does nothing. */
    public const NONE = 1;

    /** After expiration package will be auto-renewed. */
    public const PACKAGE_RENEW = 4;

    /** After expiration package will be auto-renewed and current contents will be cancelled. */
    public const PACKAGE_RENEW_CANCEL = 5;

    /** After expiration promotion will be auto-renewed. */
    public const RENEW = 2;
}
