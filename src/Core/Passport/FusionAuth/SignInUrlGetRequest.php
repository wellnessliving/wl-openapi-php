<?php

namespace WlSdk\Core\Passport\FusionAuth;

class SignInUrlGetRequest
{
    /**
     * The key of the business whose sign-in form the application shows.
     *
     * `null` if the form does not belong to a business: the user signs in on the form of the main page.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The URL to which the user must return after the sign-in: the address of the view that has asked for it.
     *
     * Must lead to this site. Empty string for the page that the user came from, or the top page.
     *
     * @var string|null
     */
    public ?string $url_return = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'url_return' => $this->url_return,
            ],
            static fn ($v) => $v !== null
        );
    }
}
