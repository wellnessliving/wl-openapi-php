<?php

namespace WlSdk\Core\Passport\FusionAuth;

use WlSdk\WlSdkClient;

/**
 * Makes the address of the sign-in on `FusionAuth`.
 */
class SignInUrl
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Makes the address of the sign-in on `FusionAuth`.
     *
     * @return SignInUrlGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(SignInUrlGetRequest $request): SignInUrlGetResponse
    {
        return new SignInUrlGetResponse($this->client->request('/Core/Passport/FusionAuth/SignInUrl.json', $request->params(), 'GET'));
    }
}
