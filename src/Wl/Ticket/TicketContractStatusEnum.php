<?php

namespace WlSdk\Wl\Ticket;

/**
 * Status of the contract of a ticket order: the decision on the terms and conditions of the event that the order was
 * sold with.
 *
 * The status is read from the decision saved at the sale, see {@link \WlSdk\Wl\Ticket\TicketContractStatusEnum}.
 *
 * Values:
 * - 1 (`AGREE`): The buyer agreed to the terms and conditions of the event.
 * - 3 (`NOT_REQUIRED`): The event had no terms and conditions when the order was sold, so there was nothing to agree
 * to.
 * - 2 (`SKIP`): The staff member who made the sale skipped the terms and conditions of the event.
 */
class TicketContractStatusEnum
{
    /** The buyer agreed to the terms and conditions of the event. */
    public const AGREE = 1;

    /** The event had no terms and conditions when the order was sold, so there was nothing to agree to. */
    public const NOT_REQUIRED = 3;

    /** The staff member who made the sale skipped the terms and conditions of the event. */
    public const SKIP = 2;
}
