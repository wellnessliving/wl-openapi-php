<?php

namespace WlSdk\Wl\Resource\Layout\Shape;

/**
 * Response from POST
 */
class LayoutShapePostResponse
{
    /**
     * The key of the shape.
     *
     *
     * For PUT and DELETE, the shape to change or to delete. For POST, the result: the new shape.
     *
     * @var string|null
     */
    public ?string $k_resource_layout_shape = null;

    public function __construct(array $data)
    {
        $this->k_resource_layout_shape = isset($data['k_resource_layout_shape']) ? (string)$data['k_resource_layout_shape'] : null;
    }
}
