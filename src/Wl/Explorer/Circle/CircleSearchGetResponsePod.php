<?php

namespace WlSdk\Wl\Explorer\Circle;

class CircleSearchGetResponsePod
{
    /**
     * The other members of the pod who hold a seat, offered or booked, the earlier offer first. Each:
     *
     * @var CircleSearchGetResponsePodMember|null
     */
    public ?CircleSearchGetResponsePodMember $a_member = null;

    /**
     * The seat of the member:
     *
     * @var CircleSearchGetResponsePodSeat|null
     */
    public ?CircleSearchGetResponsePodSeat $a_seat = null;

    /**
     * The class session of the pod:
     *
     * @var CircleSearchGetResponsePodSession|null
     */
    public ?CircleSearchGetResponsePodSession $a_session = null;

    /**
     * The end of the cancellation window, in UTC, in MySQL format: a cancel after it is late. For a booked seat it
     * is that of the booking; for an offered one, the one the booking would get now.
     *
     * @var string|null
     */
    public ?string $dtu_cancel = null;

    /**
     * The status of the pod. One of {@link \WlSdk\Wl\Explorer\Circle\CirclePodStatusEnum}: matched or booked.
     *
     * @var int|null
     * @see \WlSdk\Wl\Explorer\Circle\CirclePodStatusEnum
     */
    public ?int $id_pod_status = null;

    /**
     * Whether the system cancel of the booking held by "Match me again" would be late now. `null` if no booking is
     * held.
     *
     * @var bool|null
     */
    public ?bool $is_held_late = null;

    /**
     * Key of the pod.
     *
     * @var string|null
     */
    public ?string $k_circle_pod = null;

    /**
     * The reason line: why these members are together.
     *
     * @var string|null
     */
    public ?string $text_reason = null;

    public function __construct(array $data)
    {
        $this->a_member = isset($data['a_member']) ? new CircleSearchGetResponsePodMember((array)$data['a_member']) : null;
        $this->a_seat = isset($data['a_seat']) ? new CircleSearchGetResponsePodSeat((array)$data['a_seat']) : null;
        $this->a_session = isset($data['a_session']) ? new CircleSearchGetResponsePodSession((array)$data['a_session']) : null;
        $this->dtu_cancel = isset($data['dtu_cancel']) ? (string)$data['dtu_cancel'] : null;
        $this->id_pod_status = isset($data['id_pod_status']) ? (int)$data['id_pod_status'] : null;
        $this->is_held_late = isset($data['is_held_late']) ? (bool)$data['is_held_late'] : null;
        $this->k_circle_pod = isset($data['k_circle_pod']) ? (string)$data['k_circle_pod'] : null;
        $this->text_reason = isset($data['text_reason']) ? (string)$data['text_reason'] : null;
    }
}
