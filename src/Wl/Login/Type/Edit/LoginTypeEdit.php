<?php

namespace WlSdk\Wl\Login\Type\Edit;

use WlSdk\WlSdkClient;

/**
 * Gets a client type.
 */
class LoginTypeEdit
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Gets a client type.
     *
     * Returns the title, the description, the icon, the flags and the discounts of the type. The answer can be
     * sent
     * back to `put()` as it is.
     *
     * @return LoginTypeEditGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(LoginTypeEditGetRequest $request): LoginTypeEditGetResponse
    {
        return new LoginTypeEditGetResponse($this->client->request('/Wl/Login/Type/Edit/LoginTypeEdit.json', $request->params(), 'GET'));
    }

    /**
     * Creates a client type.
     *
     * Creates a pass holder type or a member type with the given title, description, icon, flags and discounts.
     * The
     * title, the letter, the shape and the colors of the icon are required. The new type is shown at the top of
     * the
     * list of the types of its kind. Returns the key of the new type.
     *
     * @return LoginTypeEditPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(LoginTypeEditPostRequest $request): LoginTypeEditPostResponse
    {
        return new LoginTypeEditPostResponse($this->client->request('/Wl/Login/Type/Edit/LoginTypeEdit.json', $request->params(), 'POST'));
    }

    /**
     * Changes a client type.
     *
     * Changes the fields that the request gives, and keeps the stored values of the fields that it does not give.
     * The
     * discounts are replaced only when the request gives them. The kind of the type is not changed. System types
     * may
     * be changed too.
     *
     * @return LoginTypeEditPutResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function put(LoginTypeEditPutRequest $request): LoginTypeEditPutResponse
    {
        return new LoginTypeEditPutResponse($this->client->request('/Wl/Login/Type/Edit/LoginTypeEdit.json', $request->params(), 'PUT'));
    }

    /**
     * Deletes a client type with its discounts.
     *
     * A system type is not deleted, and neither is a type that is set to a client.
     *
     * @return LoginTypeEditDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(LoginTypeEditDeleteRequest $request): LoginTypeEditDeleteResponse
    {
        return new LoginTypeEditDeleteResponse($this->client->request('/Wl/Login/Type/Edit/LoginTypeEdit.json', $request->params(), 'DELETE'));
    }
}
