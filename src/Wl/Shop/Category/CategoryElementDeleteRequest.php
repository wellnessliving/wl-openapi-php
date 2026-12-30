<?php

namespace WlSdk\Wl\Shop\Category;

class CategoryElementDeleteRequest
{
    /**
     * Key of the business that the category belongs to.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the category to edit or to remove. The result of an edit repeats it.
     *
     * `null` when the system "Unassigned" category is edited ({@link \WlSdk\Wl\Shop\Category\CategoryElement}).
     *
     * @var string|null
     */
    public ?string $k_shop_category = null;

    /**
     * Key of the category to move the items of the removed category to. An item that is in both categories stays
     * in
     * this one.
     *
     * `null` to move nothing: the items are then only taken out of the removed category.
     *
     * @var string|null
     */
    public ?string $k_shop_category_substitute = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_shop_category' => $this->k_shop_category,
            'k_shop_category_substitute' => $this->k_shop_category_substitute,
            ],
            static fn ($v) => $v !== null
        );
    }
}
