<?php

namespace WlSdk\Core\Passport\Login\SignOut;

/**
 * Response from POST
 */
class SignOutPostResponse
{
    /**
     * The address to which the whole window must be redirected to sign the user out of the site and of
     * `FusionAuth`.
     *
     * Empty string if the user has been signed out by this request.
     *
     * @var string|null
     */
    public ?string $url_sign_out = null;

    public function __construct(array $data)
    {
        $this->url_sign_out = isset($data['url_sign_out']) ? (string)$data['url_sign_out'] : null;
    }
}
