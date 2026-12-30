<?php

namespace WlSdk\Wl\Resource\Layout;

use WlSdk\WlSdkClient;

/**
 * Returns information about the specified asset layout, including assets and custom shapes.
 */
class Layout
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns information about the specified asset layout, including assets and custom shapes.
     *
     * Returns the full layout configuration including the asset list with positions and images, custom shapes with
     * coordinates and colors, and display settings such as grid dimensions and number visibility.
     * Only the assets of the asset category and of the location of the layout are returned, and only the custom
     * shapes
     * of the business of the location. If {@link \WlSdk\Wl\Resource\Layout\Layout} is sent, a layout of another
     * business is
     * refused. The result has every field that POST takes, under the same names.
     *
     * @return LayoutGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(LayoutGetRequest $request): LayoutGetResponse
    {
        return new LayoutGetResponse($this->client->request('/Wl/Resource/Layout/Layout.json', $request->params(), 'GET'));
    }

    /**
     * Creates or changes an asset layout.
     *
     * Saves the layout of the asset category {@link \WlSdk\Wl\Resource\Layout\LayoutGetResponse::$k_resource_type}
     * at the location
     * {@link \WlSdk\Wl\Resource\Layout\LayoutGetResponse::$k_location} of the business {@link
     * \WlSdk\Wl\Resource\Layout\Layout}: creates it if the category has no
     * layout at the location yet, and changes it otherwise. A field that is not sent keeps its stored value, or
     * takes
     * its default for a new layout. The result of GET may be sent back as it is: it changes nothing. A layout is
     * never
     * deleted by POST: a layout without assets is refused. The key of the saved layout is returned in
     * {@link \WlSdk\Wl\Resource\Layout\LayoutPostResponse::$k_resource_layout}.
     *
     * @return LayoutPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(LayoutPostRequest $request): LayoutPostResponse
    {
        return new LayoutPostResponse($this->client->request('/Wl/Resource/Layout/Layout.json', $request->params(), 'POST'));
    }

    /**
     * Deletes an asset layout.
     *
     * Deletes the layout {@link \WlSdk\Wl\Resource\Layout\LayoutPostResponse::$k_resource_layout} of the business
     * {@link \WlSdk\Wl\Resource\Layout\Layout}. The
     * assets and the custom shapes of the layout stay.
     *
     * @return LayoutDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(LayoutDeleteRequest $request): LayoutDeleteResponse
    {
        return new LayoutDeleteResponse($this->client->request('/Wl/Resource/Layout/Layout.json', $request->params(), 'DELETE'));
    }
}
