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
     * Signs the return URL, so that the sign-in page of `FusionAuth` accepts it, and gives the address of the page
     * that
     * starts the sign-in. The address is empty if the application must show its own sign-in form.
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
