<?php

namespace WlSdk\Wl\Reception\Design\Editor;

/**
 * Response from POST
 */
class ReceptionDesignEditorPostResponse
{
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
     * Whether the clients are allowed to check in to the sessions in progress.
     * `true` if {@link \WlSdk\Wl\Reception\Design\Editor\ReceptionDesignEditorPostResponse::$i_book_open} is a
     * positive number, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_book_open = null;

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

    public function __construct(array $data)
    {
        $this->hide_profile_images = isset($data['hide_profile_images']) ? (bool)$data['hide_profile_images'] : null;
        $this->i_book_open = isset($data['i_book_open']) ? (int)$data['i_book_open'] : null;
        $this->i_book_quick = isset($data['i_book_quick']) ? (int)$data['i_book_quick'] : null;
        $this->i_confirm_delay = isset($data['i_confirm_delay']) ? (int)$data['i_confirm_delay'] : null;
        $this->i_schedule_delay = isset($data['i_schedule_delay']) ? (int)$data['i_schedule_delay'] : null;
        $this->id_book_quick = isset($data['id_book_quick']) ? (int)$data['id_book_quick'] : null;
        $this->id_failed_sound = isset($data['id_failed_sound']) ? (int)$data['id_failed_sound'] : null;
        $this->id_success_sound = isset($data['id_success_sound']) ? (int)$data['id_success_sound'] : null;
        $this->is_attend_free = isset($data['is_attend_free']) ? (bool)$data['is_attend_free'] : null;
        $this->is_book_open = isset($data['is_book_open']) ? (bool)$data['is_book_open'] : null;
        $this->is_book_optional = isset($data['is_book_optional']) ? (bool)$data['is_book_optional'] : null;
        $this->is_client_id = isset($data['is_client_id']) ? (bool)$data['is_client_id'] : null;
        $this->is_mail = isset($data['is_mail']) ? (bool)$data['is_mail'] : null;
        $this->is_password = isset($data['is_password']) ? (bool)$data['is_password'] : null;
        $this->is_phone = isset($data['is_phone']) ? (bool)$data['is_phone'] : null;
        $this->is_reconcile_auto = isset($data['is_reconcile_auto']) ? (bool)$data['is_reconcile_auto'] : null;
        $this->show_business_name = isset($data['show_business_name']) ? (bool)$data['show_business_name'] : null;
        $this->show_confirm_screen = isset($data['show_confirm_screen']) ? (bool)$data['show_confirm_screen'] : null;
        $this->text_business_name = isset($data['text_business_name']) ? (string)$data['text_business_name'] : null;
    }
}
