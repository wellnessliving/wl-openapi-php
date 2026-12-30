<?php

namespace WlSdk\Wl\Explorer\Circle;

class CircleSearchGetRequest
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

    public function params(): array
    {
        return array_filter(
            [
            'k_circle_search' => $this->k_circle_search,
            ],
            static fn ($v) => $v !== null
        );
    }
}
