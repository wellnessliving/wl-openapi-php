<?php

namespace WlSdk\Wl\Explorer\Circle;

/**
 * Response from POST
 */
class CircleSearchPostResponse
{
    /**
     * Key of a search of the signed-in member.
     *
     * In GET, the search to read: `null` or empty for the latest search of the member. In POST, the key of the
     * search
     * that is started.
     *
     * @var string|null
     */
    public ?string $k_circle_search = null;

    public function __construct(array $data)
    {
        $this->k_circle_search = isset($data['k_circle_search']) ? (string)$data['k_circle_search'] : null;
    }
}
