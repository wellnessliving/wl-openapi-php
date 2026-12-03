<?php

namespace WlSdk\Wl\Skin\Edit;

use WlSdk\WlSdkClient;

/**
 * Gets the editable values of a widget skin of the business.
 */
class SkinEdit
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Gets the editable values of a widget skin of the business.
     *
     * Returns the type of the skin, every element of the skin with its stored value under the key that
     * `post()` takes, and the stored name, custom LESS, location, redirect and thank-you text. The
     * staff members who may view or edit the widgets of the business have access.
     *
     * @return SkinEditGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(SkinEditGetRequest $request): SkinEditGetResponse
    {
        return new SkinEditGetResponse($this->client->request('/Wl/Skin/Edit/SkinEdit.json', $request->params(), 'GET'));
    }

    /**
     * Saves a widget skin of the business.
     *
     * Saves the sent values of the skin elements and the sent name, custom LESS, location, redirect and thank-you
     * text. Everything that is not sent keeps its stored value. A value that the type of the skin does not have is
     * refused. Fires the effects of the skin editor of the back office, and logs the change. The staff members who
     * may
     * edit the widgets of the business have access.
     *
     * @return SkinEditPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(SkinEditPostRequest $request): SkinEditPostResponse
    {
        return new SkinEditPostResponse($this->client->request('/Wl/Skin/Edit/SkinEdit.json', $request->params(), 'POST'));
    }
}
