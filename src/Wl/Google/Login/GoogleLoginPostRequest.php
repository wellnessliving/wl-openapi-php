<?php

namespace WlSdk\Wl\Google\Login;

class GoogleLoginPostRequest
{
    /**
     * The mode of the page where the client signs in: a client made by the sign-in gets the lead source and the
     * way of
     * the arrival of that page.
     *
     * One of {@link \WlSdk\Wl\Mode\ModeSid}, {@link \WlSdk\Wl\Mode\ModeSid}, {@link \WlSdk\Wl\Mode\ModeSid},
     * {@link \WlSdk\Wl\Mode\ModeSid} and {@link \WlSdk\Wl\Mode\ModeSid}. `null` keeps the mode that the request
     * has by itself.
     * Any other value is ignored, and the sign-in goes on. The application of Explorer gets
     * {@link \WlSdk\Wl\Mode\ModeSid} whatever it sends.
     *
     * @var int|null
     * @see \WlSdk\Wl\Mode\ModeSid
     */
    public ?int $id_mode = null;

    /**
     * Business in which authorization is performed.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The application id.
     *
     * When application not passed, credential loaded from the application, which makes the request,
     * used {@link \WlSdk\Core\Request\Api\Application\Credential\CredentialAbstract} for load the credential.
     * For set credential need used {@link \WlSdk\Core\Request\Api\Application\Credential\Credential} and set
     * {@link \WlSdk\Core\Request\Api\Application\Credential\Credential} to {@link
     * \WlSdk\Core\Request\Api\Application\Credential\CredentialAbstract}.
     *
     * When application passed, the credential loaded by application id.
     *
     * @var string|null
     */
    public ?string $s_application = null;

    /**
     * The Google server authorization code.
     *
     * @var string|null
     */
    public ?string $s_code = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_mode' => $this->id_mode,
            'k_business' => $this->k_business,
            's_application' => $this->s_application,
            's_code' => $this->s_code,
            ],
            static fn ($v) => $v !== null
        );
    }
}
