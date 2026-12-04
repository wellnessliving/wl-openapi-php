<?php

namespace WlSdk\Core\Passport\Login\SignOut;

class SignOutPostRequest
{
    /**
     * Whether the client can redirect the whole window to the address from {@link
     * \WlSdk\Core\Passport\Login\SignOut\SignOutPostResponse::$url_sign_out}.
     *
     * A user who has signed in through `FusionAuth` can be signed out of it only by the browser that goes to the
     * sign-out
     * controller. If this is `true` and the user has signed in so, the API does not sign the user out itself, and
     * returns
     * the address of the controller. If it is `false`, the user is signed out of the site only, as before.
     *
     * @var bool|null
     */
    public ?bool $is_redirect = null;

    /**
     * The URL to which the user returns after the sign-out through the controller. Must lead to this site.
     *
     * Empty string for the sign-in page. It is used only when {@link \WlSdk\Core\Passport\Login\SignOut\SignOut}
     * is `true`.
     *
     * @var string|null
     */
    public ?string $url_return = null;

    public function params(): array
    {
        return array_filter(
            [
            'is_redirect' => $this->is_redirect,
            'url_return' => $this->url_return,
            ],
            static fn ($v) => $v !== null
        );
    }
}
