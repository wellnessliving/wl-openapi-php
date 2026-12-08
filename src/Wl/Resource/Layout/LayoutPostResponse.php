<?php

namespace WlSdk\Wl\Resource\Layout;

/**
 * Response from POST
 */
class LayoutPostResponse
{
    /**
     * The key of the layout.
     *
     * For GET and DELETE, the layout to show or to delete.
     * For POST, the result: the layout that was created or changed.
     *
     * @var string|null
     */
    public ?string $k_resource_layout = null;

    public function __construct(array $data)
    {
        $this->k_resource_layout = isset($data['k_resource_layout']) ? (string)$data['k_resource_layout'] : null;
    }
}
