<?php

namespace WlSdk\Wl\Holiday\Edit;

/**
 * Response from GET
 */
class HolidayEditGetResponse
{
    /**
     * The classes that the closed day cancels, a list of keys. Taken into account only when
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_all_class} is `false`.
     *
     * `get()` returns the stored list. For `post()` a sent list replaces
     * the stored one, and sets {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_all_class} to `false`
     * when that field is not sent. `null`
     * keeps the stored list of an edited closed day, and gives a new closed day an empty one.
     *
     * @var string[]|null
     */
    public ?array $a_class = null;

    /**
     * The events that the closed day cancels, a list of keys. Taken into account only when
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_all_event} is `false`.
     *
     * `get()` returns the stored list. For `post()` a sent list replaces
     * the stored one, and sets {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_all_event} to `false`
     * when that field is not sent. `null`
     * keeps the stored list of an edited closed day, and gives a new closed day an empty one.
     *
     * @var string[]|null
     */
    public ?array $a_event = null;

    /**
     * The clients to inform about the cancellation of their visits, a list of keys of users.
     *
     * Each client must be one of the clients whose visits the closed day cancels, as {@link
     * \WlSdk\Wl\Holiday\Edit\HolidayAffect} lists
     * them. When every way to inform ({@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_inform_mail},
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_inform_push},
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_inform_sms}) is switched off, nobody is informed.
     * When a way to inform is switched on,
     * only the clients of the list are informed; `null` informs every client whose visit the closed day cancels,
     * and an
     * empty list is refused.
     *
     * `get()` always returns `null`: the list is not stored with the closed day.
     *
     * @var string[]|null
     */
    public ?array $a_inform_client = null;

    /**
     * The locations that the closed day closes, a list of keys. Taken into account only when
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_business_scale} is `false`. Each location is
     * closed on the dates of the closed day in
     * its own time zone.
     *
     * `get()` returns the stored list, and an empty list for a closed day of the whole business
     * and for a new closed day. For `post()` a list that is not empty replaces the stored
     * locations and makes the closed day one of the listed locations; `null` or an empty list means that the
     * locations
     * are not sent, see {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_business_scale}. Must not be
     * sent together with
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$k_location}.
     *
     * @var string[]|null
     */
    public ?array $a_location = null;

    /**
     * The services that the closed day cancels, a list of keys. Taken into account only when
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_all_service} is `false`.
     *
     * `get()` returns the stored list. For `post()` a sent list replaces
     * the stored one, and sets {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_all_service} to `false`
     * when that field is not sent. `null`
     * keeps the stored list of an edited closed day, and gives a new closed day an empty one.
     *
     * @var string[]|null
     */
    public ?array $a_service = null;

    /**
     * Whether the current user may close the whole business, all of its locations.
     *
     * `false` if the business has several locations and the user may not manage all of them: such a user closes
     * the
     * selected locations only, and `post()` refuses a closed day of the whole business. `null`
     * only in a request that is not a `get`: `get()` always sets it.
     *
     * @var bool|null
     */
    public ?bool $can_business_scale = null;

    /**
     * The last date of the closed day, in the time zone of each of its locations or, for the whole business, of
     * the
     * business. For example `2026-12-31`.
     *
     * `get()` returns today for a new closed day. Required to create a closed day. `null` keeps
     * the stored date of an edited closed day.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * The first date of the closed day, in the time zone of each of its locations or, for the whole business, of
     * the
     * business. For example `2026-12-24`.
     *
     * `get()` returns today for a new closed day. Required to create a closed day. `null` keeps
     * the stored date of an edited closed day.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * The HTML of the email that informs the clients, at most 1048576 bytes.
     *
     * `get()` returns the default text of the email about a visit canceled by the staff. `null`
     * uses that default text. Required not to be empty when {@link
     * \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_inform_mail} is `true`.
     *
     * @var string|null
     */
    public ?string $html_mail = null;

    /**
     * The kind of the copy of the email that informs the clients, sent to the address of the business: one of
     * {@link \WlSdk\RsMailCopySid} constants, or `0` for no copy.
     *
     * `get()` returns `0`. `null` sends no copy.
     *
     * @var int|null
     * @see \WlSdk\RsMailCopySid
     */
    public ?int $id_mail_copy_business = null;

    /**
     * Whether the closed day cancels all the classes.
     *
     * `true` cancels all the classes, `false` only the ones of {@link
     * \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_class}.
     *
     * For `post()`, `null` keeps the stored value of an edited closed day, or sets `false` when
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_class} is sent. For a new closed day `null` means
     * `true` unless
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_class} is sent.
     *
     * @var bool|null
     */
    public ?bool $is_all_class = null;

    /**
     * Whether the closed day cancels all the events.
     *
     * `true` cancels all the events, `false` only the ones of {@link
     * \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_event}.
     *
     * For `post()`, `null` keeps the stored value of an edited closed day, or sets `false` when
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_event} is sent. For a new closed day `null` means
     * `true` unless
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_event} is sent.
     *
     * @var bool|null
     */
    public ?bool $is_all_event = null;

    /**
     * Whether the closed day cancels all the services.
     *
     * `true` cancels all the services, `false` only the ones of {@link
     * \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_service}.
     *
     * For `post()`, `null` keeps the stored value of an edited closed day, or sets `false` when
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_service} is sent. For a new closed day `null` means
     * `true` unless
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_service} is sent.
     *
     * @var bool|null
     */
    public ?bool $is_all_service = null;

    /**
     * Whether the closed day closes the whole business: all of its locations, the ones added later included.
     *
     * `true` closes the whole business: {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_location} and
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$k_location}
     * must not be sent then. `false` closes the selected locations: the sent ones, or the stored locations of an
     * edited closed day.
     *
     * For `post()`, `null` keeps the scale of an edited closed day, and closes the whole
     * business by a new closed day unless locations are sent. Only the staff that may manage all the locations may
     * close a whole business that has several locations, and only the staff with the access to every selected
     * location may close the selected locations.
     *
     * @var bool|null
     */
    public ?bool $is_business_scale = null;

    /**
     * Whether the clients of {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_inform_client} are informed
     * by email.
     *
     * `get()` returns `false`. `null` does not inform by email.
     *
     * @var bool|null
     */
    public ?bool $is_inform_mail = null;

    /**
     * Whether the clients of {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_inform_client} are informed
     * by a push notification.
     *
     * `get()` returns `false`. `null` does not inform by a push notification.
     *
     * @var bool|null
     */
    public ?bool $is_inform_push = null;

    /**
     * Whether the clients of {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_inform_client} are informed
     * by SMS.
     *
     * `get()` returns `false`. `null` does not inform by SMS.
     *
     * @var bool|null
     */
    public ?bool $is_inform_sms = null;

    /**
     * The key of the one location that the closed day closes.
     *
     * `get()` returns the location of a closed day of exactly one location, and `null` for a
     * closed day of the whole business or of several locations. For `post()` a sent location is
     * the same as {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_location} of that one location; `null`
     * or an empty string means that the
     * location is not sent, see {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_business_scale}. Must
     * not be sent together with
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_location}.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * The addresses that receive the copy of the email that informs the clients, separated by commas, at most
     * 65535
     * bytes.
     *
     * `get()` returns an empty string. `null` means an empty string.
     *
     * @var string|null
     */
    public ?string $text_business_mail = null;

    /**
     * The name of the sender of the email that informs the clients, at most 65535 bytes.
     *
     * `get()` returns an empty string. `null` means an empty string: the name of the business.
     *
     * @var string|null
     */
    public ?string $text_business_name = null;

    /**
     * The address for the replies to the email that informs the clients, at most 65535 bytes.
     *
     * `get()` returns an empty string. `null` means an empty string.
     *
     * @var string|null
     */
    public ?string $text_business_reply = null;

    /**
     * The name of the campaign that tracks the email that informs the clients, at most 1024 bytes.
     *
     * `get()` returns an empty string. `null` means an empty string: no campaign.
     *
     * @var string|null
     */
    public ?string $text_campaign = null;

    /**
     * The plain text of the email that informs the clients, at most 1048576 bytes.
     *
     * `get()` returns the default text of the email about a visit canceled by the staff. `null`
     * uses that default text. Required not to be empty when {@link
     * \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_inform_mail} is `true`.
     *
     * @var string|null
     */
    public ?string $text_mail = null;

    /**
     * The subject of the email that informs the clients, at most 65535 bytes.
     *
     * `get()` returns the default subject of the email about a visit canceled by the staff.
     * `null` uses that default subject.
     *
     * @var string|null
     */
    public ?string $text_mail_subject = null;

    /**
     * The text of the push notification that informs the clients, at most 65535 bytes.
     *
     * `get()` returns the default text of the notification about a visit canceled by the staff.
     * `null` uses that default text. Required not to be empty when {@link
     * \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_inform_push} is `true`.
     *
     * @var string|null
     */
    public ?string $text_push = null;

    /**
     * The text of the SMS that informs the clients, at most 65535 bytes.
     *
     * `get()` returns the default text of the SMS about a visit canceled by the staff. `null`
     * uses that default text. Required not to be empty when {@link
     * \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$is_inform_sms} is `true`.
     *
     * @var string|null
     */
    public ?string $text_sms = null;

    /**
     * The title of the closed day, at most 1024 characters. The spaces at its start and at its end are removed.
     *
     * `get()` returns an empty string for a new closed day. Required to create a closed day.
     * `null` keeps the stored title of an edited closed day.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->a_class = isset($data['a_class']) ? (array)$data['a_class'] : null;
        $this->a_event = isset($data['a_event']) ? (array)$data['a_event'] : null;
        $this->a_inform_client = isset($data['a_inform_client']) ? (array)$data['a_inform_client'] : null;
        $this->a_location = isset($data['a_location']) ? (array)$data['a_location'] : null;
        $this->a_service = isset($data['a_service']) ? (array)$data['a_service'] : null;
        $this->can_business_scale = isset($data['can_business_scale']) ? (bool)$data['can_business_scale'] : null;
        $this->dl_end = isset($data['dl_end']) ? (string)$data['dl_end'] : null;
        $this->dl_start = isset($data['dl_start']) ? (string)$data['dl_start'] : null;
        $this->html_mail = isset($data['html_mail']) ? (string)$data['html_mail'] : null;
        $this->id_mail_copy_business = isset($data['id_mail_copy_business']) ? (int)$data['id_mail_copy_business'] : null;
        $this->is_all_class = isset($data['is_all_class']) ? (bool)$data['is_all_class'] : null;
        $this->is_all_event = isset($data['is_all_event']) ? (bool)$data['is_all_event'] : null;
        $this->is_all_service = isset($data['is_all_service']) ? (bool)$data['is_all_service'] : null;
        $this->is_business_scale = isset($data['is_business_scale']) ? (bool)$data['is_business_scale'] : null;
        $this->is_inform_mail = isset($data['is_inform_mail']) ? (bool)$data['is_inform_mail'] : null;
        $this->is_inform_push = isset($data['is_inform_push']) ? (bool)$data['is_inform_push'] : null;
        $this->is_inform_sms = isset($data['is_inform_sms']) ? (bool)$data['is_inform_sms'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->text_business_mail = isset($data['text_business_mail']) ? (string)$data['text_business_mail'] : null;
        $this->text_business_name = isset($data['text_business_name']) ? (string)$data['text_business_name'] : null;
        $this->text_business_reply = isset($data['text_business_reply']) ? (string)$data['text_business_reply'] : null;
        $this->text_campaign = isset($data['text_campaign']) ? (string)$data['text_campaign'] : null;
        $this->text_mail = isset($data['text_mail']) ? (string)$data['text_mail'] : null;
        $this->text_mail_subject = isset($data['text_mail_subject']) ? (string)$data['text_mail_subject'] : null;
        $this->text_push = isset($data['text_push']) ? (string)$data['text_push'] : null;
        $this->text_sms = isset($data['text_sms']) ? (string)$data['text_sms'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
