<?php

namespace WlSdk\Core\Passport\Passkey;

class PasskeyCredentialGetResponseCredential
{
    /**
     * Origins of the other addresses of the site where this credential works too, for example
     * `https://www.example.com`.
     *  Empty if the site has one address.
     *
     * @var string[]|null
     */
    public ?array $a_origin = null;

    /**
     * Date and time when this credential was registered.
     *
     * @var string|null
     */
    public ?string $dtu_create = null;

    /**
     * Date and time when this credential was last used to sign in, or `null` if never used.
     *
     * @var string|null
     */
    public ?string $dtu_last_use = null;

    /**
     * One of {@link \WlSdk\Core\Passport\Passkey\PasskeyDeviceTypeEnum} values.
     *
     * @var int|null
     * @see \WlSdk\Core\Passport\Passkey\PasskeyDeviceTypeEnum
     */
    public ?int $id_device_type = null;

    /**
     * One of {@link \WlSdk\Core\Passport\Passkey\PasskeyCredentialStatusEnum} values.
     *
     * @var int|null
     * @see \WlSdk\Core\Passport\Passkey\PasskeyCredentialStatusEnum
     */
    public ?int $id_status = null;

    /**
     * `true` if the credential is currently backed up.
     *
     * @var bool|null
     */
    public ?bool $is_backed_up = null;

    /**
     * Credential key.
     *
     * @var string|null
     */
    public ?string $k_passkey_credential = null;

    /**
     * `WebAuthn` credential ID, base64url encoded without padding. Clients pass it to the signal methods of
     *  `WebAuthn` (for example `PublicKeyCredential.signalUnknownCredential()`) after the credential is revoked,
     *  so the device deletes its copy of the passkey.
     *
     * @var string|null
     */
    public ?string $s_credential_id = null;

    /**
     * `WebAuthn` user handle (`user.id`) stored with the passkey on the device, base64url encoded without padding.
     *  The same for every credential of the user, and equal to {@link
     * \WlSdk\Core\Passport\Passkey\PasskeyCredentialGetResponse::$s_user_handle}.
     *
     * @var string|null
     */
    public ?string $s_user_handle = null;

    /**
     * Relying Party ID of this credential: the address of the site that it belongs to, for example
     * `www.example.com`.
     *
     * @var string|null
     */
    public ?string $s_rp_id = null;

    /**
     * Name of this credential, assigned at registration and changed by `put()`.
     *
     * @var string|null
     */
    public ?string $text_device = null;

    /**
     * Name of the provider of the authenticator (for example the password manager) in the current language, or an
     *  empty string if the provider is not known, which includes the passkeys registered before the provider was
     *  recorded. Unlike `text_device` it is not changed by the user.
     *
     * @var string|null
     */
    public ?string $text_provider = null;

    /**
     * URL of the icon of the provider for a dark theme, or an empty string if the provider is not known or has no
     *  such icon.
     *
     * @var string|null
     */
    public ?string $url_icon_dark = null;

    /**
     * URL of the icon of the provider for a light theme, or an empty string if the provider is not known or has no
     *  such icon.
     *
     * @var string|null
     */
    public ?string $url_icon_light = null;

    public function __construct(array $data)
    {
        $this->a_origin = isset($data['a_origin']) ? (array)$data['a_origin'] : null;
        $this->dtu_create = isset($data['dtu_create']) ? (string)$data['dtu_create'] : null;
        $this->dtu_last_use = isset($data['dtu_last_use']) ? (string)$data['dtu_last_use'] : null;
        $this->id_device_type = isset($data['id_device_type']) ? (int)$data['id_device_type'] : null;
        $this->id_status = isset($data['id_status']) ? (int)$data['id_status'] : null;
        $this->is_backed_up = isset($data['is_backed_up']) ? (bool)$data['is_backed_up'] : null;
        $this->k_passkey_credential = isset($data['k_passkey_credential']) ? (string)$data['k_passkey_credential'] : null;
        $this->s_credential_id = isset($data['s_credential_id']) ? (string)$data['s_credential_id'] : null;
        $this->s_user_handle = isset($data['s_user_handle']) ? (string)$data['s_user_handle'] : null;
        $this->s_rp_id = isset($data['s_rp_id']) ? (string)$data['s_rp_id'] : null;
        $this->text_device = isset($data['text_device']) ? (string)$data['text_device'] : null;
        $this->text_provider = isset($data['text_provider']) ? (string)$data['text_provider'] : null;
        $this->url_icon_dark = isset($data['url_icon_dark']) ? (string)$data['url_icon_dark'] : null;
        $this->url_icon_light = isset($data['url_icon_light']) ? (string)$data['url_icon_light'] : null;
    }
}
