<?php

namespace WlSdk\Wl\Resource\Layout\Shape;

class LayoutShapePutRequest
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

    /**
     * The start angle of the cut sector of the shape {@link \WlSdk\Wl\Resource\Layout\Shape\LayoutShapeSid}, from
     * 0 to 360 degrees.
     * Is not stored for other shapes.
     *
     * For POST, `null` for `0`. For PUT, `null` to keep the stored angle.
     *
     * @var int|null
     * @see \WlSdk\Wl\Resource\Layout\Shape\LayoutShapeSid
     */
    public ?int $i_degree_from = null;

    /**
     * The end angle of the cut sector of the shape {@link \WlSdk\Wl\Resource\Layout\Shape\LayoutShapeSid}, from 0
     * to 360 degrees.
     * Is not stored for other shapes.
     *
     * For POST, `null` for `0`. For PUT, `null` to keep the stored angle.
     *
     * @var int|null
     * @see \WlSdk\Wl\Resource\Layout\Shape\LayoutShapeSid
     */
    public ?int $i_degree_to = null;

    /**
     * The color of the shape, in hex with the leading `#`.
     *
     * For POST, `null` for the default color. For PUT, `null` to keep the stored color.
     *
     * @var string|null
     */
    public ?string $s_color_background = null;

    /**
     * The color of the label of the shape, in hex with the leading `#`.
     *
     * For POST, `null` for the default color. For PUT, `null` to keep the stored color.
     *
     * @var string|null
     */
    public ?string $s_color_foreground = null;

    /**
     * The label of the shape, at most 65535 bytes.
     *
     * For POST, `null` for no label. For PUT, `null` to keep the stored label.
     *
     * @var string|null
     */
    public ?string $s_text = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_resource_layout_shape' => $this->k_resource_layout_shape,
            'i_degree_from' => $this->i_degree_from,
            'i_degree_to' => $this->i_degree_to,
            's_color_background' => $this->s_color_background,
            's_color_foreground' => $this->s_color_foreground,
            's_text' => $this->s_text,
            ],
            static fn ($v) => $v !== null
        );
    }
}
