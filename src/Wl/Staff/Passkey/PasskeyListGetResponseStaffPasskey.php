<?php

namespace WlSdk\Wl\Staff\Passkey;

class PasskeyListGetResponseStaffPasskey
{
    /**
     * Date and time when the passkey was registered.
     *
     * @var string|null
     */
    public ?string $dtu_create = null;

    /**
     * Date and time when the passkey was last used to sign in, or `null` if it was never used.
     *
     * @var string|null
     */
    public ?string $dtu_last_use = null;

    /**
     * Passkey key.
     *
     * @var string|null
     */
    public ?string $k_passkey_credential = null;

    /**
     * Name of the passkey.
     *
     * @var string|null
     */
    public ?string $text_device = null;

    /**
     * Name of the provider of the authenticator (for example the password manager) in the current language, or
     * an empty string if the provider is not known, which includes the passkeys registered before the provider
     * was recorded.
     *
     * @var string|null
     */
    public ?string $text_provider = null;

    /**
     * URL of the icon of the provider for a dark theme, or an empty string if the provider is not known or has
     * no such icon.
     *
     * @var string|null
     */
    public ?string $url_icon_dark = null;

    /**
     * URL of the icon of the provider for a light theme, or an empty string if the provider is not known or has
     * no such icon.
     *
     * @var string|null
     */
    public ?string $url_icon_light = null;

    public function __construct(array $data)
    {
        $this->dtu_create = isset($data['dtu_create']) ? (string)$data['dtu_create'] : null;
        $this->dtu_last_use = isset($data['dtu_last_use']) ? (string)$data['dtu_last_use'] : null;
        $this->k_passkey_credential = isset($data['k_passkey_credential']) ? (string)$data['k_passkey_credential'] : null;
        $this->text_device = isset($data['text_device']) ? (string)$data['text_device'] : null;
        $this->text_provider = isset($data['text_provider']) ? (string)$data['text_provider'] : null;
        $this->url_icon_dark = isset($data['url_icon_dark']) ? (string)$data['url_icon_dark'] : null;
        $this->url_icon_light = isset($data['url_icon_light']) ? (string)$data['url_icon_light'] : null;
    }
}
