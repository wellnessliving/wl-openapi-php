<?php

namespace WlSdk\Wl\Resource\Layout;

class LayoutDeleteRequest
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
     * The key of the layout.
     *
     * For GET and DELETE, the layout to show or to delete.
     * For POST, the result: the layout that was created or changed.
     *
     * @var string|null
     */
    public ?string $k_resource_layout = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_resource_layout' => $this->k_resource_layout,
            ],
            static fn ($v) => $v !== null
        );
    }
}
