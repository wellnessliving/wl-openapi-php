<?php

namespace WlSdk\Wl\Promotion\Editor\List;

/**
 * The types of Purchase Options that the dialog "Create a Purchase Option" of the list offers (WL-97153).
 *
 * The type is what staff choose in the first step of the dialog. It is not a program: the program of a new Purchase
 * Option
 * is decided by the type and the service category together ({@link
 * \WlSdk\Wl\Promotion\Editor\List\ListEndpointGetResponse::$a_create}).
 *
 * Last used ID: 4.
 *
 * Values:
 * - 4 (`GUEST_PASS`): A guest pass: a pass that lets a client bring a guest.
 * - 1 (`MEMBERSHIP`): A membership: recurring access, billed on a set schedule, such as monthly.
 * - 2 (`PACKAGE`): A package: Purchase Options and products sold together. It has no service category.
 * - 3 (`SESSION_PASS`): A session pass: a set number of visits.
 */
class ListCreateTypeEnum
{
    /** A guest pass: a pass that lets a client bring a guest. */
    public const GUEST_PASS = 4;

    /** A membership: recurring access, billed on a set schedule, such as monthly. */
    public const MEMBERSHIP = 1;

    /** A package: Purchase Options and products sold together. It has no service category. */
    public const PACKAGE = 2;

    /** A session pass: a set number of visits. */
    public const SESSION_PASS = 3;
}
