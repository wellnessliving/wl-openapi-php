<?php

namespace WlSdk\Wl\Explorer\Circle;

class CircleSearchGetResponseSearch
{
    /**
     * When an open search expires, in UTC, in MySQL format.
     *
     * @var string|null
     */
    public ?string $dtu_expire = null;

    /**
     * The status of the search. One of {@link \WlSdk\Wl\Explorer\Circle\CircleSearchStatusEnum}.
     *
     * @var int|null
     * @see \WlSdk\Wl\Explorer\Circle\CircleSearchStatusEnum
     */
    public ?int $id_search_status = null;

    /**
     * Whether the search ended with no pod: the state "No match yet", with "Search again"
     * ({@link \WlSdk\Wl\Explorer\Circle\CircleSearchStatusEnum}).
     *
     * @var bool|null
     */
    public ?bool $is_no_match = null;

    /**
     * Key of the search.
     *
     * @var string|null
     */
    public ?string $k_circle_search = null;

    public function __construct(array $data)
    {
        $this->dtu_expire = isset($data['dtu_expire']) ? (string)$data['dtu_expire'] : null;
        $this->id_search_status = isset($data['id_search_status']) ? (int)$data['id_search_status'] : null;
        $this->is_no_match = isset($data['is_no_match']) ? (bool)$data['is_no_match'] : null;
        $this->k_circle_search = isset($data['k_circle_search']) ? (string)$data['k_circle_search'] : null;
    }
}
