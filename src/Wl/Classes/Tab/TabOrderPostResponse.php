<?php

namespace WlSdk\Wl\Classes\Tab;

/**
 * Response from POST
 */
class TabOrderPostResponse
{
    /**
     * The tabs in their new order: the first one is shown first.
     *
     * The tabs of the business that are not in the list are shown after the listed ones. An empty list removes the
     * saved order, and the tabs are shown in the default order.
     *
     * Each element has the next structure:
     *
     * @var TabOrderPostResponseTab[]|null
     */
    public ?array $a_tab = null;

    public function __construct(array $data)
    {
        $this->a_tab = isset($data['a_tab']) ? array_map(static fn ($item) => new TabOrderPostResponseTab((array)$item), (array)$data['a_tab']) : null;
    }
}
