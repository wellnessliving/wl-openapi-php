<?php

namespace WlSdk\Wl\Login\Type\Edit;

class LoginTypeEditDeleteRequest
{
    /**
     * Key of the business of the client type.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the client type.
     *
     * In a request of `post()`, the result is the key of the created type.
     *
     * @var string|null
     */
    public ?string $k_login_type = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_login_type' => $this->k_login_type,
            ],
            static fn ($v) => $v !== null
        );
    }
}
