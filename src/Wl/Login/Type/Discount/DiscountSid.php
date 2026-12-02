<?php

namespace WlSdk\Wl\Login\Type\Discount;

/**
 * Categories of purchases for which may be applied discounts via client/member types.
 *
 * Last used ID: 10.
 *
 * Values:
 * - 1 (`APPOINTMENT`): Appointment Purchase Options.
 * - 2 (`CLASSES`): Class/Event Purchase Options.
 * - 6 (`ONE_CLASS`): One visit of class.
 * - 7 (`ONE_EVENT`): One visit of event.
 * - 10 (`ONE_RESOURCE`): One bookable asset.
 * - 8 (`ONE_SERVICE`): One appointment of service.
 * - 3 (`PACKAGE`): Packages.
 * - 4 (`PRODUCT`): Products.
 * - 9 (`RESOURCE`): Asset Purchase Options.
 * - 5 (`VISIT`): Gym visits.
 */
class DiscountSid
{
    /** Appointment Purchase Options. */
    public const APPOINTMENT = 1;

    /** Class/Event Purchase Options. */
    public const CLASSES = 2;

    /** One visit of class. */
    public const ONE_CLASS = 6;

    /** One visit of event. */
    public const ONE_EVENT = 7;

    /** One bookable asset. */
    public const ONE_RESOURCE = 10;

    /** One appointment of service. */
    public const ONE_SERVICE = 8;

    /** Packages. */
    public const PACKAGE = 3;

    /** Products. */
    public const PRODUCT = 4;

    /** Asset Purchase Options. */
    public const RESOURCE = 9;

    /** Gym visits. */
    public const VISIT = 5;
}
