<?php

namespace WlSdk\Wl\Resource\Layout\Shape;

use WlSdk\WlSdkClient;

/**
 * Creates a custom shape.
 */
class LayoutShape
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Creates a custom shape.
     *
     * Creates a shape of the type {@link \WlSdk\Wl\Resource\Layout\Shape\LayoutShape} for the business
     * {@link \WlSdk\Wl\Resource\Layout\Shape\LayoutShape}, and returns its key in {@link
     * \WlSdk\Wl\Resource\Layout\Shape\LayoutShapePostResponse::$k_resource_layout_shape}.
     * The colors that are not sent take the default colors, the label is empty if it is not sent, and the angles
     * are
     * `0` if they are not sent.
     *
     * @return LayoutShapePostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(LayoutShapePostRequest $request): LayoutShapePostResponse
    {
        return new LayoutShapePostResponse($this->client->request('/Wl/Resource/Layout/Shape/LayoutShape.json', $request->params(), 'POST'));
    }

    /**
     * Changes a custom shape.
     *
     * Changes the shape {@link \WlSdk\Wl\Resource\Layout\Shape\LayoutShapePostResponse::$k_resource_layout_shape}
     * of the business
     * {@link \WlSdk\Wl\Resource\Layout\Shape\LayoutShape}. A field that is not sent keeps its stored value. The
     * angles are stored for
     * the shape {@link \WlSdk\Wl\Resource\Layout\Shape\LayoutShapeSid} only.
     *
     * @return LayoutShapePutResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function put(LayoutShapePutRequest $request): LayoutShapePutResponse
    {
        return new LayoutShapePutResponse($this->client->request('/Wl/Resource/Layout/Shape/LayoutShape.json', $request->params(), 'PUT'));
    }

    /**
     * Deletes a custom shape.
     *
     * Deletes the shape {@link \WlSdk\Wl\Resource\Layout\Shape\LayoutShapePostResponse::$k_resource_layout_shape}
     * of the business
     * {@link \WlSdk\Wl\Resource\Layout\Shape\LayoutShape}. The asset layouts that hold the shape keep its position
     * until they are saved
     * again: the saving drops it, and GET of a layout does not return it.
     *
     * @return LayoutShapeDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(LayoutShapeDeleteRequest $request): LayoutShapeDeleteResponse
    {
        return new LayoutShapeDeleteResponse($this->client->request('/Wl/Resource/Layout/Shape/LayoutShape.json', $request->params(), 'DELETE'));
    }
}
