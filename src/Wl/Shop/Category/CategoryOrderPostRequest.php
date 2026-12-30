<?php

namespace WlSdk\Wl\Shop\Category;

class CategoryOrderPostRequest
{
    /**
     * Key of the business whose store categories are ordered.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Keys of the store categories of the business in the new order, the first category first.
     *
     * @var string[]|null
     */
    public ?array $a_shop_category = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'a_shop_category' => $this->a_shop_category,
            ],
            static fn ($v) => $v !== null
        );
    }
}
