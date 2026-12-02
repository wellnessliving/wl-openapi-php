<?php

namespace WlSdk\Wl\Login\Type;

use WlSdk\WlSdkClient;

/**
 * Sets the order of the client types of one kind.
 */
class LoginTypeOrder
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Sets the order of the client types of one kind.
     *
     * Takes the keys of all the client types of the kind that take part in the order, in the new order: the first
     * key
     * is shown at the top of the list. The list must hold every such type of the business and nothing else.
     *
     * @return LoginTypeOrderPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(LoginTypeOrderPostRequest $request): LoginTypeOrderPostResponse
    {
        return new LoginTypeOrderPostResponse($this->client->request('/Wl/Login/Type/LoginTypeOrder.json', $request->params(), 'POST'));
    }

    /**
     * Moves a client type one step up or down.
     *
     * Swaps the place of the client type with the type next to it in the list of the types of its kind. The
     * predefined
     * types other than the active one can not be moved.
     *
     * @return LoginTypeOrderPutResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function put(LoginTypeOrderPutRequest $request): LoginTypeOrderPutResponse
    {
        return new LoginTypeOrderPutResponse($this->client->request('/Wl/Login/Type/LoginTypeOrder.json', $request->params(), 'PUT'));
    }
}
