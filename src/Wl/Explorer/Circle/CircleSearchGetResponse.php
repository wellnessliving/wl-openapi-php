<?php

namespace WlSdk\Wl\Explorer\Circle;

/**
 * Response from GET
 */
class CircleSearchGetResponse
{
    /**
     * The pod of the signed-in member: the pod that is matched or booked, in which the member holds a seat,
     * offered or
     * booked. Of the other members of the pod only the first name, the initials and the warm-anchor flag are
     * given.
     *
     * `null` if there is no such pod: without {@link
     * \WlSdk\Wl\Explorer\Circle\CircleSearchPostResponse::$k_circle_search} the member holds no such seat;
     * with it, the search of the key holds no such seat.
     *
     *
     *
     * The structure:
     *
     * @var CircleSearchGetResponsePod|null
     */
    public ?CircleSearchGetResponsePod $a_pod = null;

    /**
     * The search of the signed-in member: its status and whether it ended with no pod ("No match yet").
     *
     * Without {@link \WlSdk\Wl\Explorer\Circle\CircleSearchPostResponse::$k_circle_search} it is the latest search
     * of the member, `null` if the member
     * never started one; with it, the search of the key.
     *
     *
     *
     * The structure:
     *
     * @var CircleSearchGetResponseSearch|null
     */
    public ?CircleSearchGetResponseSearch $a_search = null;

    public function __construct(array $data)
    {
        $this->a_pod = isset($data['a_pod']) ? new CircleSearchGetResponsePod((array)$data['a_pod']) : null;
        $this->a_search = isset($data['a_search']) ? new CircleSearchGetResponseSearch((array)$data['a_search']) : null;
    }
}
