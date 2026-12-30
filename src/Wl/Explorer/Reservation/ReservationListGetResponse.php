<?php

namespace WlSdk\Wl\Explorer\Reservation;

/**
 * Response from GET
 */
class ReservationListGetResponse
{
    /**
     * Reservations of the client, sorted by the date of the session and then by the key of the visit. Every
     * element has
     * the next keys:
     *
     * @var ReservationListGetResponseReservation[]|null
     */
    public ?array $a_reservation = null;

    public function __construct(array $data)
    {
        $this->a_reservation = isset($data['a_reservation']) ? array_map(static fn ($item) => new ReservationListGetResponseReservation((array)$item), (array)$data['a_reservation']) : null;
    }
}
