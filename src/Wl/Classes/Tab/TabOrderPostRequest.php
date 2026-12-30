<?php

namespace WlSdk\Wl\Classes\Tab;

class TabOrderPostRequest
{
    /**
     * The business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The tabs in their new order: the first one is shown first.
     *
     * The tabs of the business that are not in the list are shown after the listed ones. An empty list removes the
     * saved order, and the tabs are shown in the default order.
     *
     * Each element has the next structure:
     *
     * @var array[]|null
     */
    public ?array $a_tab = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'a_tab' => $this->a_tab,
            ],
            static fn ($v) => $v !== null
        );
    }
}
