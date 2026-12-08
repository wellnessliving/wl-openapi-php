<?php

namespace WlSdk\Wl\Resource\Layout\Shape;

class LayoutShapeDeleteRequest
{
    /**
     * The key of the business of the shape. Required.
     *
     *
     * The current user must have the access to edit the assets of this business. For PUT and DELETE, a shape of
     * another business is refused.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of the shape.
     *
     *
     * For PUT and DELETE, the shape to change or to delete. For POST, the result: the new shape.
     *
     * @var string|null
     */
    public ?string $k_resource_layout_shape = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_resource_layout_shape' => $this->k_resource_layout_shape,
            ],
            static fn ($v) => $v !== null
        );
    }
}
