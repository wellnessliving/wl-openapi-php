<?php

namespace WlSdk\Core\Passport\Login\SignOut;

use WlSdk\WlSdkClient;

/**
 * Signs user out.
 */
class SignOut
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Signs user out.
     *
     * Requires the user to be signed in, fires a before-logout event allowing listeners to intercept or
     * handle the logout, then clears the current session. Throws an error if the user is authenticated
     * via SAML SSO, as API-based logout is not supported in that case.
     *
     * A user who has signed in through `FusionAuth` is not signed out here when the client can redirect the window
     * ({@link \WlSdk\Core\Passport\Login\SignOut\SignOut}): the sign-out is done by the controller, to which the
     * address is returned.
     *
     * @return SignOutPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(SignOutPostRequest $request): SignOutPostResponse
    {
        return new SignOutPostResponse($this->client->request('/Core/Passport/Login/SignOut/SignOut.json', $request->params(), 'POST'));
    }
}
