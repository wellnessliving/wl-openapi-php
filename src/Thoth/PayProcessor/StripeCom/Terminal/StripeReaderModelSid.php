<?php

namespace WlSdk\Thoth\PayProcessor\StripeCom\Terminal;

/**
 * Stripe device type of reader.
 *
 * Values:
 * - 1 (`BBPOS_WISEPAD3`): The BBPOS Wise Pad 3 is a handheld reader for use with mobile applications.
 * - 4 (`BBPOS_WISEPOS_E`): The BBPOS Wise POS E is a countertop reader for Stripe Terminal apps.
 *   It connects to the Stripe Terminal SDK over the internet.
 * - 11 (`MOBILE_PHONE_READER`): A phone of the staff that takes contactless payments itself by Tap to Pay of the
 * Elevate Staff app.
 *
 *   `stripe.com` registers such a phone as a reader of the location, so it comes in the list of the readers of a
 *   location. It is no hardware that staff register.
 * - 9 (`SIMULATED_STRIPE_S700`): Simulated Stripe Reader S700, for tests without a device.
 * - 10 (`SIMULATED_STRIPE_S710`): Simulated Stripe Reader S710, for tests without a device.
 * - 6 (`SIMULATED_WISEPOS_E`): SIMULATED Wise POS E.
 * - 2 (`STRIPE_M2`): Stripe Reader M2 is a small, robust reader for use with mobile applications.
 * - 7 (`STRIPE_S700`): Stripe Reader S700 is a countertop smart reader for Stripe Terminal apps.
 *   It connects to the Stripe Terminal SDK over the internet (Wi-Fi or Ethernet).
 * - 8 (`STRIPE_S710`): Stripe Reader S710 is the Stripe Reader S700 with a cellular connection as well.
 *   It connects to the Stripe Terminal SDK over the internet.
 *
 *   Stripe documents both models on one page.
 */
class StripeReaderModelSid
{
    /** The BBPOS Wise Pad 3 is a handheld reader for use with mobile applications. */
    public const BBPOS_WISEPAD3 = 1;

    /** The BBPOS Wise POS E is a countertop reader for Stripe Terminal apps. */
    public const BBPOS_WISEPOS_E = 4;

    /** A phone of the staff that takes contactless payments itself by Tap to Pay of the Elevate Staff app. */
    public const MOBILE_PHONE_READER = 11;

    /** Simulated Stripe Reader S700, for tests without a device. */
    public const SIMULATED_STRIPE_S700 = 9;

    /** Simulated Stripe Reader S710, for tests without a device. */
    public const SIMULATED_STRIPE_S710 = 10;

    /** SIMULATED Wise POS E. */
    public const SIMULATED_WISEPOS_E = 6;

    /** Stripe Reader M2 is a small, robust reader for use with mobile applications. */
    public const STRIPE_M2 = 2;

    /** Stripe Reader S700 is a countertop smart reader for Stripe Terminal apps. */
    public const STRIPE_S700 = 7;

    /** Stripe Reader S710 is the Stripe Reader S700 with a cellular connection as well. */
    public const STRIPE_S710 = 8;
}
