<?php

namespace WlSdk\Core\Passport\Passkey;

/**
 * Response from POST
 */
class PasskeyRegisterPostResponse
{
    /**
     * Key of the new passkey.
     *
     * Filled in when finishing the ceremony.
     *
     * @var string|null
     */
    public ?string $k_passkey_credential = null;

    public function __construct(array $data)
    {
        $this->k_passkey_credential = isset($data['k_passkey_credential']) ? (string)$data['k_passkey_credential'] : null;
    }
}
