<?php

namespace WlSdk\Wl\Shop\Category;

class CategoryElementPostRequest
{
    /**
     * `true` to edit the system "Unassigned" category, the one that holds the items without a category. It has no
     * key,
     * so {@link \WlSdk\Wl\Shop\Category\CategoryElementPostResponse::$k_shop_category} is not sent then, and only
     * its default flag and its sort may be
     * changed. `false` to edit the category of {@link
     * \WlSdk\Wl\Shop\Category\CategoryElementPostResponse::$k_shop_category}.
     *
     * @var bool|null
     */
    public ?bool $is_unassigned = null;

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
     * The custom order of the items of the category, the first item first. Sent only together with
     * {@link \WlSdk\Wl\Shop\Category\CategoryElement} equal to {@link
     * \WlSdk\Wl\Shop\Category\ShopCategorySortSid}, and required then.
     *
     * Each element is the key of an item and the ID of its table, joined by a colon: `12345:776`. The tables are
     * `776` for a product, `977` for a discount code, `239` for a Purchase Option and `224` for a class or an
     * event
     * . Every
     * item belongs to the business, an item is given once, and the list holds 256 items at most
     * . The items are not required to be in the category.
     *
     * `null` to keep the current sort of the items.
     *
     * @var int[]|null
     */
    public ?array $a_order = null;

    /**
     * The direction of the sort of the items of the category.
     *
     * Required with every {@link \WlSdk\Wl\Shop\Category\CategoryElement} except the custom sort, where it may be
     * sent or not and
     * is kept as sent. Sent only together with {@link \WlSdk\Wl\Shop\Category\CategoryElement}.
     *
     * `null` to keep the current sort of the items.
     *
     * @var int|null
     * @see \WlSdk\Core\Sid\SortOrderSid
     */
    public ?int $id_order = null;

    /**
     * How the items of the category are sorted.
     *
     * The custom sort needs {@link \WlSdk\Wl\Shop\Category\CategoryElement}, the other sorts need
     * {@link \WlSdk\Wl\Shop\Category\CategoryElement}.
     *
     * `null` to keep the current sort of the items.
     *
     * @var int|null
     * @see \WlSdk\Wl\Shop\Category\ShopCategorySortSid
     */
    public ?int $id_sort = null;

    /**
     * Whether the category is selected by default when a client opens the store.
     *
     * `null` to keep the current value.
     *
     * @var bool|null
     */
    public ?bool $is_default = null;

    /**
     * New description of the category in the language of the user, 10240 characters at most. An empty string
     * clears
     * the description.
     *
     * `null` to keep the current description.
     *
     * @var string|null
     */
    public ?string $text_description = null;

    /**
     * New title of the category in the language of the user, 100 characters at most. Leading and trailing spaces
     * are
     * removed, and the title may not be empty.
     *
     * `null` to keep the current title.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function params(): array
    {
        return array_filter(
            [
            'is_unassigned' => $this->is_unassigned,
            'k_business' => $this->k_business,
            'k_shop_category' => $this->k_shop_category,
            'a_order' => $this->a_order,
            'id_order' => $this->id_order,
            'id_sort' => $this->id_sort,
            'is_default' => $this->is_default,
            'text_description' => $this->text_description,
            'text_title' => $this->text_title,
            ],
            static fn ($v) => $v !== null
        );
    }
}
