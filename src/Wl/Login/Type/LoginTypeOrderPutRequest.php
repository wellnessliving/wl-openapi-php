<?php

namespace WlSdk\Wl\Login\Type;

class LoginTypeOrderPutRequest
{
    /**
     * `true` to move the client type one step up in the list, `false` to move it one step down.
     *
     * @var bool|null
     */
    public ?bool $is_up = null;

    /**
     * Key of the business of the client types.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the client type to move.
     *
     * @var string|null
     */
    public ?string $k_login_type = null;

    public function params(): array
    {
        return array_filter(
            [
            'is_up' => $this->is_up,
            'k_business' => $this->k_business,
            'k_login_type' => $this->k_login_type,
            ],
            static fn ($v) => $v !== null
        );
    }
}
