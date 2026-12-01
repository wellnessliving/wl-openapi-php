<?php

namespace WlSdk\Wl\Reception\Roster\Design;

/**
 * Response from POST
 */
class ReceptionRosterDesignEditPostResponse
{
    /**
     * Image that is displayed in the Attendance Web App, the same as {@link
     * \WlSdk\Wl\Reception\Roster\Design\ReceptionRosterDesignGetResponse::$a_image}.
     *
     * @var ReceptionRosterDesignEditPostResponseImage|null
     */
    public ?ReceptionRosterDesignEditPostResponseImage $a_image = null;

    /**
     * Whether to hide the profile images of the clients.
     * `true` if the profile images of the clients are hidden, `false` otherwise.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $hide_profile_images = null;

    /**
     * Number of seconds of inactivity before the automatic redirect. A positive number.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var int|null
     */
    public ?int $i_attendance_direct_delay = null;

    /**
     * Number of minutes for the client check-in window after a session has started.
     * `0` turns off the check-in to the sessions in progress: {@link
     * \WlSdk\Wl\Reception\Roster\Design\ReceptionRosterDesignEditPostResponse::$is_book_open}
     * becomes `false`.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var int|null
     */
    public ?int $i_book_open = null;

    /**
     * Size of the look ahead window of the Attendance Web App, in the units of
     * {@link \WlSdk\Wl\Reception\Roster\Design\ReceptionRosterDesignEditPostResponse::$id_book_quick_app}. The
     * window may not be longer than a day.
     * `0` turns the window off: {@link
     * \WlSdk\Wl\Reception\Roster\Design\ReceptionRosterDesignEditPostResponse::$is_book_quick_app} becomes
     * `false`, and
     * {@link \WlSdk\Wl\Reception\Roster\Design\ReceptionRosterDesignEditPostResponse::$id_book_quick_app} is reset
     * to minutes.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var int|null
     */
    public ?int $i_book_quick_app = null;

    /**
     * Delay in seconds on the confirmation screen of the Attendance Web App before the redirect to the login
     * screen.
     * A positive number.
     *
     * Ignored while the confirmation screen is off ({@link
     * \WlSdk\Wl\Reception\Roster\Design\ReceptionRosterDesignEditPostResponse::$show_confirm_screen} is
     * `false`): the stored value is kept then.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var int|null
     */
    public ?int $i_confirm_delay = null;

    /**
     * ID of the action to take on the automatic redirect. One of {@link \WlSdk\Wl\Reception\Roster\DirectSid}
     * constants.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var int|null
     * @see \WlSdk\Wl\Reception\Roster\DirectSid
     */
    public ?int $id_attendance_direct = null;

    /**
     * Unit of time of the look ahead window of the Attendance Web App: minutes or hours.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_book_quick_app = null;

    /**
     * Whether the clients are allowed to check in unpaid.
     * `true` if the clients are allowed to check in unpaid, `false` otherwise.
     *
     * The same setting is used by the business policies and by the Self Check-In.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_attend_free = null;

    /**
     * Whether the clients are allowed to check in to the sessions in progress.
     * `true` if {@link \WlSdk\Wl\Reception\Roster\Design\ReceptionRosterDesignEditPostResponse::$i_book_open} is a
     * positive number, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_book_open = null;

    /**
     * Whether the clients are allowed to check in without a prior booking.
     * `true` if the clients are allowed to check in without a prior booking, `false` otherwise.
     *
     * The same setting is used by the business policies and by the Self Check-In.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_book_optional = null;

    /**
     * Whether the clients are allowed to check in before a session has started, in the look ahead window.
     * `true` if {@link \WlSdk\Wl\Reception\Roster\Design\ReceptionRosterDesignEditPostResponse::$i_book_quick_app}
     * is a positive number, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_book_quick_app = null;

    /**
     * Code of the background color of the Attendance Web App: a hex code without `#`, for example `b3d2e3`.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var string|null
     */
    public ?string $s_color = null;

    /**
     * Whether to show the name of the business in the Attendance Web App.
     * `true` to show the name of the business, `false` not to show.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $show_business_name = null;

    /**
     * Whether to show the confirmation screen in the Attendance Web App.
     * `true` to show the confirmation screen, `false` not to show.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $show_confirm_screen = null;

    /**
     * Name of the business to display in the Attendance Web App, 64 characters at most.
     * Saved in the language of the request.
     *
     * `null` keeps the stored value. In the result: the saved value.
     *
     * @var string|null
     */
    public ?string $text_business_name = null;

    public function __construct(array $data)
    {
        $this->a_image = isset($data['a_image']) ? new ReceptionRosterDesignEditPostResponseImage((array)$data['a_image']) : null;
        $this->hide_profile_images = isset($data['hide_profile_images']) ? (bool)$data['hide_profile_images'] : null;
        $this->i_attendance_direct_delay = isset($data['i_attendance_direct_delay']) ? (int)$data['i_attendance_direct_delay'] : null;
        $this->i_book_open = isset($data['i_book_open']) ? (int)$data['i_book_open'] : null;
        $this->i_book_quick_app = isset($data['i_book_quick_app']) ? (int)$data['i_book_quick_app'] : null;
        $this->i_confirm_delay = isset($data['i_confirm_delay']) ? (int)$data['i_confirm_delay'] : null;
        $this->id_attendance_direct = isset($data['id_attendance_direct']) ? (int)$data['id_attendance_direct'] : null;
        $this->id_book_quick_app = isset($data['id_book_quick_app']) ? (int)$data['id_book_quick_app'] : null;
        $this->is_attend_free = isset($data['is_attend_free']) ? (bool)$data['is_attend_free'] : null;
        $this->is_book_open = isset($data['is_book_open']) ? (bool)$data['is_book_open'] : null;
        $this->is_book_optional = isset($data['is_book_optional']) ? (bool)$data['is_book_optional'] : null;
        $this->is_book_quick_app = isset($data['is_book_quick_app']) ? (bool)$data['is_book_quick_app'] : null;
        $this->s_color = isset($data['s_color']) ? (string)$data['s_color'] : null;
        $this->show_business_name = isset($data['show_business_name']) ? (bool)$data['show_business_name'] : null;
        $this->show_confirm_screen = isset($data['show_confirm_screen']) ? (bool)$data['show_confirm_screen'] : null;
        $this->text_business_name = isset($data['text_business_name']) ? (string)$data['text_business_name'] : null;
    }
}
