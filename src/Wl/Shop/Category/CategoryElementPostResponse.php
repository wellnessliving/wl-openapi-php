<?php

namespace WlSdk\Wl\Shop\Category;

/**
 * Response from POST
 */
class CategoryElementPostResponse
{
    /**
     * Key of the category to edit or to remove. The result of an edit repeats it.
     *
     * `null` when the system "Unassigned" category is edited ({@link \WlSdk\Wl\Shop\Category\CategoryElement}).
     *
     * @var string|null
     */
    public ?string $k_shop_category = null;

    public function __construct(array $data)
    {
        $this->k_shop_category = isset($data['k_shop_category']) ? (string)$data['k_shop_category'] : null;
    }
}
