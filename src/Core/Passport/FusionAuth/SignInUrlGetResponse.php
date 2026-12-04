<?php

namespace WlSdk\Core\Passport\FusionAuth;

/**
 * Response from GET
 */
class SignInUrlGetResponse
{
    /**
     * The address to which the browser must be redirected to sign in.
     *
     * Empty string if the form of the application signs in itself: the sign-in through `FusionAuth` is switched
     * off
     * for this form, or the business has no page.
     *
     * @var string|null
     */
    public ?string $url_sign_in = null;

    public function __construct(array $data)
    {
        $this->url_sign_in = isset($data['url_sign_in']) ? (string)$data['url_sign_in'] : null;
    }
}
