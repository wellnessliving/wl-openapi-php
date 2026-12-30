<?php

namespace WlSdk\Core\Passport\Passkey;

/**
 * Response from GET
 */
class PasskeyCredentialGetResponse
{
    /**
     * List of the signed-in user's registered passkey credentials.
     *
     * @var PasskeyCredentialGetResponseCredential[]|null
     */
    public ?array $a_credential = null;

    /**
     * Relying Party ID of the main address of the site, the `rpId` the `WebAuthn` signal methods need.
     *
     * Filled when listing the credentials. The same for every client of the environment. Where the site has
     * several addresses,
     * every credential has its own one, `s_rp_id` of {@link
     * \WlSdk\Core\Passport\Passkey\PasskeyCredentialGetResponse::$a_credential}.
     *
     * @var string|null
     */
    public ?string $s_rp_id = null;

    /**
     * `WebAuthn` user handle (`user.id`) of the listed user, base64url encoded without padding.
     *
     * Filled when listing the credentials, even if the list is empty, so a client can find and delete the passkeys
     * it
     * stores for this user that were revoked elsewhere (by another staff member, on another device).
     *
     * @var string|null
     */
    public ?string $s_user_handle = null;

    public function __construct(array $data)
    {
        $this->a_credential = isset($data['a_credential']) ? array_map(static fn ($item) => new PasskeyCredentialGetResponseCredential((array)$item), (array)$data['a_credential']) : null;
        $this->s_rp_id = isset($data['s_rp_id']) ? (string)$data['s_rp_id'] : null;
        $this->s_user_handle = isset($data['s_user_handle']) ? (string)$data['s_user_handle'] : null;
    }
}
