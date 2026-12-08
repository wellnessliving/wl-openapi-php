<?php

namespace WlSdk\Wl\Resource\Layout;

/**
 * Response from GET
 */
class LayoutGetResponse
{
    /**
     * The list of assets.
     *
     * For POST, the assets to place on the layout, replacing the stored list; `null` to keep the stored list. The
     * keys
     * `a_image` and `s_title` are ignored. Every asset must be of the asset category and at the location of the
     * layout. Its position is `i_cell_x` and `i_cell_y` if the layout is snapped to the grid, `i_left` and `i_top`
     * otherwise. The stored assets that GET does not return, because the asset is inactive or its number is above
     * its quantity, are kept where their position fits the grid mode of the layout, unless the list holds the same
     * asset with the same number. A stored asset that does not exist any more, or is now of another category or at
     * another location, is dropped. The list may not be empty. `s_name` is a text of at most 65535 bytes, and may
     * be
     * absent.
     *
     * Every element contains the following keys:
     *
     * @var LayoutGetResponseResource[]|null
     */
    public ?array $a_resource = null;

    /**
     * A list of custom shapes.
     *
     * For POST, the custom shapes to place on the layout, replacing the stored list; `null` to keep the stored
     * list,
     * without the shapes that were deleted since. Every shape must be of the business {@link
     * \WlSdk\Wl\Resource\Layout\Layout},
     * and `f_height`, `f_width`, `i_left`, `i_radius` and `i_top` must be numbers. The other keys are ignored.
     *
     * Every element is an array with the following keys:
     *
     * @var LayoutGetResponseShapeCustom[]|null
     */
    public ?array $a_shape_custom = null;

    /**
     * A list of shapes and icons.
     *
     * For POST, the shapes and icons to place on the layout, replacing the stored list; `null` to keep the stored
     * list. Their position is `i_cell_x` and `i_cell_y` if the layout is snapped to the grid, `i_left` and `i_top`
     * otherwise. Other keys are ignored.
     *
     * Every element is an array with the following keys:
     *
     * @var LayoutGetResponseShapeIcon[]|null
     */
    public ?array $a_shape_icon = null;

    /**
     * The ratio of the width of the layout to its height.
     *
     * For GET, `null` if the layout has no ratio stored.
     * For POST, `null` to keep the stored ratio, or `1` for a new layout.
     *
     * @var float|null
     */
    public ?float $f_resolution = null;

    /**
     * The grid size.
     *
     * For POST, from 1 to 100; is used if snap to grid is enabled. `null` to keep the stored size.
     *
     * @var int|null
     */
    public ?int $i_grid = null;

    /**
     * The size of the elements of the layout.
     *
     * For POST, `null` to keep the stored size, or {@link \WlSdk\Wl\Resource\Layout\LayoutItemSizeSid} for a new
     * layout.
     *
     * @var int|null
     * @see \WlSdk\Wl\Resource\Layout\LayoutItemSizeSid
     */
    public ?int $id_resource_layout_item_size = null;

    /**
     * This will be `true` if snap to grid is enabled. Otherwise, this will be `false`.
     *
     * For POST, `null` to keep the stored value, or `false` for a new layout.
     *
     * @var bool|null
     */
    public ?bool $is_grid = null;

    /**
     * The key of the location of the layout.
     *
     *
     * For POST, required: the location of the business {@link \WlSdk\Wl\Resource\Layout\Layout}. A category has
     * one layout at
     * a location, so POST changes the layout of the category and the location if there is one, and creates it
     * otherwise.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * The key of the asset category.
     *
     * For POST, required: the asset category of the business {@link \WlSdk\Wl\Resource\Layout\Layout}.
     *
     * @var string|null
     */
    public ?string $k_resource_type = null;

    /**
     * The color for active assets. Hex encoding with prefix `#`.
     *
     * For POST, `null` to keep the stored color, or `#1763B2` for a new layout.
     *
     * @var string|null
     */
    public ?string $s_color_active = null;

    /**
     * This will be `true` if asset names are displayed. Otherwise, this will be `false`.
     *
     * For POST, `null` to keep the stored value, or `true` for a new layout.
     *
     * @var bool|null
     */
    public ?bool $show_name = null;

    /**
     * This will be `true` if asset numbers are displayed. Otherwise, this will be `false`.
     *
     * For POST, `null` to keep the stored value, or `true` for a new layout.
     *
     * @var bool|null
     */
    public ?bool $show_number = null;

    public function __construct(array $data)
    {
        $this->a_resource = isset($data['a_resource']) ? array_map(static fn ($item) => new LayoutGetResponseResource((array)$item), (array)$data['a_resource']) : null;
        $this->a_shape_custom = isset($data['a_shape_custom']) ? array_map(static fn ($item) => new LayoutGetResponseShapeCustom((array)$item), (array)$data['a_shape_custom']) : null;
        $this->a_shape_icon = isset($data['a_shape_icon']) ? array_map(static fn ($item) => new LayoutGetResponseShapeIcon((array)$item), (array)$data['a_shape_icon']) : null;
        $this->f_resolution = isset($data['f_resolution']) ? (float)$data['f_resolution'] : null;
        $this->i_grid = isset($data['i_grid']) ? (int)$data['i_grid'] : null;
        $this->id_resource_layout_item_size = isset($data['id_resource_layout_item_size']) ? (int)$data['id_resource_layout_item_size'] : null;
        $this->is_grid = isset($data['is_grid']) ? (bool)$data['is_grid'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->k_resource_type = isset($data['k_resource_type']) ? (string)$data['k_resource_type'] : null;
        $this->s_color_active = isset($data['s_color_active']) ? (string)$data['s_color_active'] : null;
        $this->show_name = isset($data['show_name']) ? (bool)$data['show_name'] : null;
        $this->show_number = isset($data['show_number']) ? (bool)$data['show_number'] : null;
    }
}
