<?php

namespace WlSdk\Wl\Explorer\Reservation;

class ReservationListGetResponseReservation
{
    /**
     * Date and time of the session in UTC.
     *
     * @var string|null
     */
    public ?string $dtu_date = null;

    /**
     * Overall rating from 1 to 5 that the client gave to this visit in a review. `null` for
     * an upcoming reservation and for a visit without a rating.
     *
     * @var int|null
     */
    public ?int $i_rate = null;

    /**
     * Number of clients in the active list of the class. `null` for an appointment.
     *
     * @var int|null
     */
    public ?int $i_spot_filled = null;

    /**
     * Source of the reservation, a value of {@link \WlSdk\Wl\Explorer\Reservation\ReservationSourceEnum}.
     *
     * @var int|null
     * @see \WlSdk\Wl\Explorer\Reservation\ReservationSourceEnum
     */
    public ?int $id_source = null;

    /**
     * Status of the visit, a value of {@link \WlSdk\Wl\Visit\VisitSid}.
     *
     * @var int|null
     * @see \WlSdk\Wl\Visit\VisitSid
     */
    public ?int $id_visit = null;

    /**
     * `true` if the session has ended, `false` if it is upcoming.
     *
     * @var bool|null
     */
    public ?bool $is_past = null;

    /**
     * Business where the reservation is made.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Visit key.
     *
     * @var string|null
     */
    public ?string $k_visit = null;

    /**
     * Name of the business. `null` if the business has no title.
     *
     * @var string|null
     */
    public ?string $text_business = null;

    /**
     * Title of the class or of the service. `null` if it is not known.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->dtu_date = isset($data['dtu_date']) ? (string)$data['dtu_date'] : null;
        $this->i_rate = isset($data['i_rate']) ? (int)$data['i_rate'] : null;
        $this->i_spot_filled = isset($data['i_spot_filled']) ? (int)$data['i_spot_filled'] : null;
        $this->id_source = isset($data['id_source']) ? (int)$data['id_source'] : null;
        $this->id_visit = isset($data['id_visit']) ? (int)$data['id_visit'] : null;
        $this->is_past = isset($data['is_past']) ? (bool)$data['is_past'] : null;
        $this->k_business = isset($data['k_business']) ? (string)$data['k_business'] : null;
        $this->k_visit = isset($data['k_visit']) ? (string)$data['k_visit'] : null;
        $this->text_business = isset($data['text_business']) ? (string)$data['text_business'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
