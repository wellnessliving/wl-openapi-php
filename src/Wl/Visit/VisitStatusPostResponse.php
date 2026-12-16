<?php

namespace WlSdk\Wl\Visit;

/**
 * Response from POST
 */
class VisitStatusPostResponse
{
    /**
     * The status of the visit from which the transition is made. One of the {@link \WlSdk\Wl\Visit\VisitSid}
     * constants.
     *
     * If the visit status is passed, it will be used to check with the actual status in the database.
     * If `null`, the visit hasn't yet passed.
     *
     * If the status of this parameter is out of date, the API call will refresh it.
     *
     * @var int|null
     * @see \WlSdk\Wl\Visit\VisitSid
     */
    public ?int $id_visit_from = null;

    public function __construct(array $data)
    {
        $this->id_visit_from = isset($data['id_visit_from']) ? (int)$data['id_visit_from'] : null;
    }
}
