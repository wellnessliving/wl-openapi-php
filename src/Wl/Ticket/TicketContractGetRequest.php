<?php

namespace WlSdk\Wl\Ticket;

class TicketContractGetRequest
{
    /**
     * Business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the class period of the session that the check-in list is open for.
     *
     * @var string|null
     */
    public ?string $k_class_period = null;

    /**
     * Number of the order: key of the purchase the tickets were bought with, the same as `k_purchase` of
     * {@link \WlSdk\Wl\Ticket\TicketListGetResponse::$a_order}.
     *
     * The order must have a ticket of the class period that is not removed.
     *
     * @var string|null
     */
    public ?string $k_purchase = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_class_period' => $this->k_class_period,
            'k_purchase' => $this->k_purchase,
            ],
            static fn ($v) => $v !== null
        );
    }
}
