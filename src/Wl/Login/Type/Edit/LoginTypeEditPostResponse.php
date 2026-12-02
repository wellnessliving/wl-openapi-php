<?php

namespace WlSdk\Wl\Login\Type\Edit;

/**
 * Response from POST
 */
class LoginTypeEditPostResponse
{
    /**
     * Key of the client type.
     *
     * In a request of `post()`, the result is the key of the created type.
     *
     * @var string|null
     */
    public ?string $k_login_type = null;

    public function __construct(array $data)
    {
        $this->k_login_type = isset($data['k_login_type']) ? (string)$data['k_login_type'] : null;
    }
}
