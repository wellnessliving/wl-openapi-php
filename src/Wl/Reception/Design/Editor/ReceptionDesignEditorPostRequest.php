<?php

namespace WlSdk\Wl\Reception\Design\Editor;

class ReceptionDesignEditorPostRequest
{
    /**
     * Key of the business.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Whether to hide the profile images of the clients after a client signs in on the kiosk.
     * `true` if the profile images of the clients are hidden, `false` otherwise.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $hide_profile_images = null;

    /**
     * Number of minutes for the client check-in window after a session has started, 255 at most.
     * `0` turns off the check-in to the sessions in progress: {@link
     * \WlSdk\Wl\Reception\Design\Editor\ReceptionDesignEditorPostResponse::$is_book_open} becomes
     * `false`.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var int|null
     */
    public ?int $i_book_open = null;

    /**
     * Size of the look ahead window, in the units of {@link
     * \WlSdk\Wl\Reception\Design\Editor\ReceptionDesignEditorPostResponse::$id_book_quick}.
     * `0` turns the window off, and {@link
     * \WlSdk\Wl\Reception\Design\Editor\ReceptionDesignEditorPostResponse::$id_book_quick} is reset to minutes
     * then.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var int|null
     */
    public ?int $i_book_quick = null;

    /**
     * Delay in seconds on the check-in confirmation screen before the redirect to the login screen, from 1 to 255.
     *
     * Ignored while the confirmation screen is off ({@link
     * \WlSdk\Wl\Reception\Design\Editor\ReceptionDesignEditorPostResponse::$show_confirm_screen} is
     * `false`): the stored value is kept then.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var int|null
     */
    public ?int $i_confirm_delay = null;

    /**
     * Delay in seconds on the schedule screen before the redirect to the login screen, from 1 to 255.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var int|null
     */
    public ?int $i_schedule_delay = null;

    /**
     * Unit of time of the look ahead window: minutes or hours.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_book_quick = null;

    /**
     * ID of the sound for a failed check-in. One of {@link \WlSdk\Wl\Reception\Design\CheckInSoundSid} constants.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var int|null
     * @see \WlSdk\Wl\Reception\Design\CheckInSoundSid
     */
    public ?int $id_failed_sound = null;

    /**
     * ID of the sound for a successful check-in. One of {@link \WlSdk\Wl\Reception\Design\CheckInSoundSid}
     * constants.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var int|null
     * @see \WlSdk\Wl\Reception\Design\CheckInSoundSid
     */
    public ?int $id_success_sound = null;

    /**
     * Whether the clients are allowed to check in unpaid.
     * `true` if the clients are allowed to check in unpaid, `false` otherwise.
     *
     * The same setting is used by the business policies and by the Attendance Web App.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_attend_free = null;

    /**
     * Whether the clients are allowed to check in without a prior booking.
     * `true` if the clients are allowed to check in without a prior booking, `false` otherwise.
     *
     * The same setting is used by the business policies and by the Attendance Web App.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_book_optional = null;

    /**
     * Whether the clients may check in by their client ID.
     * `true` if the clients may check in by their client ID, `false` otherwise.
     *
     * At least one of {@link \WlSdk\Wl\Reception\Design\Editor\ReceptionDesignEditorPostResponse::$is_client_id},
     * {@link \WlSdk\Wl\Reception\Design\Editor\ReceptionDesignEditorPostResponse::$is_mail}
     * and {@link \WlSdk\Wl\Reception\Design\Editor\ReceptionDesignEditorPostResponse::$is_phone} must be `true`
     * after the save.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_client_id = null;

    /**
     * Whether the clients may check in by their email.
     * `true` if the clients may check in by their email, `false` otherwise.
     *
     * At least one of {@link \WlSdk\Wl\Reception\Design\Editor\ReceptionDesignEditorPostResponse::$is_client_id},
     * {@link \WlSdk\Wl\Reception\Design\Editor\ReceptionDesignEditorPostResponse::$is_mail}
     * and {@link \WlSdk\Wl\Reception\Design\Editor\ReceptionDesignEditorPostResponse::$is_phone} must be `true`
     * after the save.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_mail = null;

    /**
     * Whether the clients must enter their password to check in.
     * `true` if the password is required, `false` otherwise.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_password = null;

    /**
     * Whether the clients may check in by their phone number.
     * `true` if the clients may check in by their phone number, `false` otherwise.
     *
     * At least one of {@link \WlSdk\Wl\Reception\Design\Editor\ReceptionDesignEditorPostResponse::$is_client_id},
     * {@link \WlSdk\Wl\Reception\Design\Editor\ReceptionDesignEditorPostResponse::$is_mail}
     * and {@link \WlSdk\Wl\Reception\Design\Editor\ReceptionDesignEditorPostResponse::$is_phone} must be `true`
     * after the save.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_phone = null;

    /**
     * Whether the unpaid visits are reconciled automatically upon the check-in.
     * `true` if the unpaid visits are reconciled automatically, `false` otherwise.
     *
     * Always saved as `false` while the clients are not allowed to check in unpaid
     * ({@link \WlSdk\Wl\Reception\Design\Editor\ReceptionDesignEditorPostResponse::$is_attend_free} is `false`).
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_reconcile_auto = null;

    /**
     * Whether to show the name of the business on the kiosk.
     * `true` to show the name of the business, `false` not to show.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $show_business_name = null;

    /**
     * Whether to show the confirmation screen after a client checks in on the kiosk.
     * `true` to show the confirmation screen, `false` not to show.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $show_confirm_screen = null;

    /**
     * Name of the business to display on the kiosk, not empty and 64 characters at most.
     * Saved in the language of the request.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var string|null
     */
    public ?string $text_business_name = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'hide_profile_images' => $this->hide_profile_images,
            'i_book_open' => $this->i_book_open,
            'i_book_quick' => $this->i_book_quick,
            'i_confirm_delay' => $this->i_confirm_delay,
            'i_schedule_delay' => $this->i_schedule_delay,
            'id_book_quick' => $this->id_book_quick,
            'id_failed_sound' => $this->id_failed_sound,
            'id_success_sound' => $this->id_success_sound,
            'is_attend_free' => $this->is_attend_free,
            'is_book_optional' => $this->is_book_optional,
            'is_client_id' => $this->is_client_id,
            'is_mail' => $this->is_mail,
            'is_password' => $this->is_password,
            'is_phone' => $this->is_phone,
            'is_reconcile_auto' => $this->is_reconcile_auto,
            'show_business_name' => $this->show_business_name,
            'show_confirm_screen' => $this->show_confirm_screen,
            'text_business_name' => $this->text_business_name,
            ],
            static fn ($v) => $v !== null
        );
    }
}
