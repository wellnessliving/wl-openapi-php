<?php

namespace WlSdk\Wl\Explorer\Circle;

class CircleSearchGetResponsePodSeat
{
    /**
     * When the hold of an offered seat ends, in UTC, in MySQL format.
     *
     * @var string|null
     */
    public ?string $dtu_hold = null;

    /**
     * The status of the seat. One of {@link \WlSdk\Wl\Explorer\Circle\CircleSeatStatusEnum}: offered or booked.
     *
     * @var int|null
     * @see \WlSdk\Wl\Explorer\Circle\CircleSeatStatusEnum
     */
    public ?int $id_seat_status = null;

    /**
     * Whether the member is the warm-anchor of the pod, who books with the own membership.
     *
     * @var bool|null
     */
    public ?bool $is_warm_anchor = null;

    /**
     * Key of the seat.
     *
     * @var string|null
     */
    public ?string $k_circle_seat = null;

    public function __construct(array $data)
    {
        $this->dtu_hold = isset($data['dtu_hold']) ? (string)$data['dtu_hold'] : null;
        $this->id_seat_status = isset($data['id_seat_status']) ? (int)$data['id_seat_status'] : null;
        $this->is_warm_anchor = isset($data['is_warm_anchor']) ? (bool)$data['is_warm_anchor'] : null;
        $this->k_circle_seat = isset($data['k_circle_seat']) ? (string)$data['k_circle_seat'] : null;
    }
}
