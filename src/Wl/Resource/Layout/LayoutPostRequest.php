<?php

namespace WlSdk\Wl\Resource\Layout;

class LayoutPostRequest
{
    /**
     * The key of the business.
     *
     *
     * For GET, the business to which the location of the layout must belong: a layout of another business is
     * refused. `null` not to check it.
     * For POST and DELETE, the business whose layout is written; required. The current user must have the access
     * to
     * edit the assets of this business.
     *
     * @var string|null
     */
    public ?string $k_business = null;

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
     * @var array[]|null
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
     * @var array[]|null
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
     * @var array[]|null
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

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'a_resource' => $this->a_resource,
            'a_shape_custom' => $this->a_shape_custom,
            'a_shape_icon' => $this->a_shape_icon,
            'f_resolution' => $this->f_resolution,
            'i_grid' => $this->i_grid,
            'id_resource_layout_item_size' => $this->id_resource_layout_item_size,
            'is_grid' => $this->is_grid,
            'k_location' => $this->k_location,
            'k_resource_type' => $this->k_resource_type,
            's_color_active' => $this->s_color_active,
            'show_name' => $this->show_name,
            'show_number' => $this->show_number,
            ],
            static fn ($v) => $v !== null
        );
    }
}
