<?php

namespace WlSdk\Wl\Coupon\Editor;

use WlSdk\WlSdkClient;

/**
 * Returns the settings of a Gift Card.
 */
class CouponEditor
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the settings of a Gift Card.
     *
     * For a saved Gift Card returns its settings, for a new Gift Card of the given type the settings that it
     * starts
     * with: it is sold from the moment of the sale and never expires, it is active and sold online, it has no
     * texts,
     * no amounts and no items, and a Gift Card of the type {@link \WlSdk\Wl\Coupon\TypeSid} lets the client enter
     * an amount.
     * A setting that the Gift Card does not have is `null`.
     *
     * @return CouponEditorGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(CouponEditorGetRequest $request): CouponEditorGetResponse
    {
        return new CouponEditorGetResponse($this->client->request('/Wl/Coupon/Editor/CouponEditor.json', $request->params(), 'GET'));
    }

    /**
     * Creates or changes a Gift Card.
     *
     * Creates a Gift Card of the given type when no Gift Card is given, changes the given Gift Card otherwise, and
     * returns the key of the saved Gift Card. A setting that is not sent keeps its saved value (for a new Gift
     * Card,
     * the value that GET returns for it), and a list that is sent replaces the saved list. A setting that the Gift
     * Card does not have by its type, its activation or its way to expire is refused when it is sent.
     *
     * @return CouponEditorPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(CouponEditorPostRequest $request): CouponEditorPostResponse
    {
        return new CouponEditorPostResponse($this->client->request('/Wl/Coupon/Editor/CouponEditor.json', $request->params(), 'POST'));
    }
}
