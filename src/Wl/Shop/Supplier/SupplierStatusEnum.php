<?php

namespace WlSdk\Wl\Shop\Supplier;

/**
 * The filter of the suppliers of a business by their status, as the list of suppliers takes it
 * ({@link \WlSdk\Wl\Shop\Supplier\SupplierList}).
 *
 * Last used ID: 3.
 *
 * Values:
 * - 2 (`ACTIVE`): Only the active suppliers.
 * - 1 (`ALL`): Every supplier, the active and the inactive ones. It is the value that a request which sends no status
 * means.
 * - 3 (`INACTIVE`): Only the inactive suppliers.
 */
class SupplierStatusEnum
{
    /** Only the active suppliers. */
    public const ACTIVE = 2;

    /** Every supplier, the active and the inactive ones. It is the value that a request which sends no status means. */
    public const ALL = 1;

    /** Only the inactive suppliers. */
    public const INACTIVE = 3;
}
