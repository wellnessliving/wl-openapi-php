<?php

namespace WlSdk\Wl\Passport\Login\Enter;

class PassportOtpPostRequest
{
    /**
     * Business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Email of an existing account, to use instead of {@link \WlSdk\Wl\Passport\Login\Enter\PassportOtp}.
     *
     * Empty to give the user by {@link \WlSdk\Wl\Passport\Login\Enter\PassportOtp}. When the email is given,
     * {@link \WlSdk\Wl\Passport\Login\Enter\PassportOtp}
     * must be empty. Spaces around the email are ignored. At most 255 characters, the size of the email of an
     * account.
     *
     * @var string|null
     */
    public ?string $text_mail = null;

    /**
     * User key.
     *
     * @var string|null
     */
    public ?string $uid = null;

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
     * Otp code integer that was random generated.
     *
     * @var string|null
     */
    public ?string $s_otp_code = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'text_mail' => $this->text_mail,
            'uid' => $this->uid,
            'id_mode' => $this->id_mode,
            's_otp_code' => $this->s_otp_code,
            ],
            static fn ($v) => $v !== null
        );
    }
}
