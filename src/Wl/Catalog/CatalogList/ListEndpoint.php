<?php

namespace WlSdk\Wl\Catalog\CatalogList;

use WlSdk\WlSdkClient;

/**
 * Retrieves a list of all sale items.
 */
class ListEndpoint
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Retrieves a list of all sale items.
     *
     * Used to render the full client-facing store catalog for a business. Returns all purchasable items -
     * promotions, products, events, and coupons - merged across the business's categories. The separate
     * de-duplicated list and category list support both the flat and category-tabbed views.
     *
     * With `is_visitor` and without `uid`, the events are the ones a visitor who is not signed in gets.
     *
     * In the paged mode, when `i_last` is set or `a_item` is not empty, the items are read from a list cached for
     * 10 minutes, filtered and sorted by `a_filter`, and one page of them is returned with the categories of the
     * sidebar; or the items of `a_item` are looked up.
     *
     * In the fast mode, when `is_fast` is set, all the items of the business are returned at once, from a list
     * cached
     * per business and language for 10 minutes and filtered for the requester. The inputs of the paged mode, a
     * direct
     * link and a location are refused in this mode.
     *
     * POST does the same with `a_filter_post` and `a_item_post`, sent in the body of the request.
     *
     * @return ListEndpointGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(ListEndpointGetRequest $request): ListEndpointGetResponse
    {
        return new ListEndpointGetResponse($this->client->request('/Wl/Catalog/CatalogList/List.json', $request->params(), 'GET'));
    }

    /**
     * Retrieves a list of all sale items, with the filter and the items to look up sent in the body of the request.
     *
     * Works exactly as `get()` method. This method exists so that the filter and the sort of the
     * paged mode ({@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint}) and the items to look up ({@link
     * \WlSdk\Wl\Catalog\CatalogList\ListEndpoint}) can be
     * sent in the body of the request instead of the URL, which avoids the limit of the length of the URL. They
     * replace {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint} and {@link
     * \WlSdk\Wl\Catalog\CatalogList\ListEndpoint}, which are not read from a POST request; the
     * other inputs stay in the URL. In the fast mode ({@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint}) a
     * non-empty
     * {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint} or {@link \WlSdk\Wl\Catalog\CatalogList\ListEndpoint} is
     * refused.
     *
     * @return ListEndpointPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(ListEndpointPostRequest $request): ListEndpointPostResponse
    {
        return new ListEndpointPostResponse($this->client->request('/Wl/Catalog/CatalogList/List.json', $request->params(), 'POST'));
    }
}
