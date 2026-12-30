<?php

namespace WlSdk\Wl\Catalog\CatalogList;

class ListPostRequest
{
    /**
     * Arguments from direct purchase link, which can give additional access to products, which are available
     * only by such link.
     *
     * @var array|null
     */
    public ?array $a_direct_link = null;

    /**
     * Offset of the page: the number of the items shown before it. `0` for the first page.
     *
     * `null` to return all the items at once in {@link
     * \WlSdk\Wl\Catalog\CatalogList\ListEndpointGetResponse::$a_product} and {@link
     * \WlSdk\Wl\Catalog\CatalogList\ListEndpointGetResponse::$a_product_duplicate},
     * unless {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint} is not empty. When set, {@link
     * \WlSdk\Wl\Catalog\CatalogList\ListEndpointGetResponse::$a_product} holds one page of the
     * items, filtered and sorted by {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint}.
     *
     * @var int|null
     */
    public ?int $i_last = null;

    /**
     * Number of the items in a page of the paged mode. See {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint}.
     *
     * @var int|null
     */
    public ?int $i_limit = 20;

    /**
     * `true` to consider the requirement to have a credit card for booking
     * (this requirement can be set in business settings)
     * `false` to ignore it.
     *
     * @var bool|null
     */
    public ?bool $is_credit_card_check = true;

    /**
     * Whether to return all the items of the business at once, in the fast mode.
     *
     * `true` returns all the items of the business at once in {@link
     * \WlSdk\Wl\Catalog\CatalogList\ListEndpointGetResponse::$a_product}, from a list cached per
     * business and language for 10 minutes and filtered for the requester: the items for some client types or
     * groups, the private events and the events with an age limit that is not public are left out when the
     * requester may not see them. {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint} and {@link
     * \WlSdk\Wl\Catalog\CatalogList\ListEndpoint} choose the requester as in
     * the other modes and keep their validation. {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint} is ignored.
     * The request is
     * refused when it also has {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint}, a non-empty {@link
     * \WlSdk\Wl\Catalog\CatalogList\ListEndpoint} or
     * {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint}, a non-empty {@link
     * \WlSdk\Wl\Catalog\CatalogList\ListEndpoint} or {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint}, a
     * non-empty {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint} or a non-empty {@link
     * \WlSdk\Wl\Catalog\CatalogList\ListEndpoint}.
     *
     * `false` to use the full mode or the paged mode.
     *
     * @var bool|null
     */
    public ?bool $is_fast = null;

    /**
     * Whether to return the events as the store shows them to a visitor who is not signed in.
     *
     * `true` to not check the events against the signed-in user: the card on file, the booking rules, the flag of
     * the location and the restrictions are checked as for a visitor. Used only when {@link
     * \WlSdk\Wl\Catalog\CatalogList\ListEndpoint} is
     * empty; a given {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint} is still used.
     * `false` to check the events against {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint}, or against the
     * signed-in user when
     * {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint} is empty.
     *
     * @var bool|null
     */
    public ?bool $is_visitor = null;

    /**
     * The business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of a location. If `0`, all products in the business are retrieved.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * The key of user.
     *
     * @var string|null
     */
    public ?string $uid = null;

    /**
     * Filter and sort of the paged mode for a POST request: the same keys with the same meaning as
     * {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint}, sent in the body of the request instead of the URL, so
     * that a long filter is not
     * limited by the length of the URL.
     *
     * @var array|null
     */
    public ?array $a_filter_post = null;

    /**
     * Items to look up by their keys, for a POST request: the same elements with the same meaning as
     * {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint}, sent in the body of the request instead of the URL, so
     * that a long list is not
     * limited by the length of the URL.
     *
     * @var array[]|null
     */
    public ?array $a_item_post = null;

    public function params(): array
    {
        return array_filter(
            [
            'a_direct_link' => $this->a_direct_link,
            'i_last' => $this->i_last,
            'i_limit' => $this->i_limit,
            'is_credit_card_check' => $this->is_credit_card_check,
            'is_fast' => $this->is_fast,
            'is_visitor' => $this->is_visitor,
            'k_business' => $this->k_business,
            'k_location' => $this->k_location,
            'uid' => $this->uid,
            'a_filter_post' => $this->a_filter_post,
            'a_item_post' => $this->a_item_post,
            ],
            static fn ($v) => $v !== null
        );
    }
}
