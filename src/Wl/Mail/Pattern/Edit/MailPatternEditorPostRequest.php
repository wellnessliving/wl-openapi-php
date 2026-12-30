<?php

namespace WlSdk\Wl\Mail\Pattern\Edit;

class MailPatternEditorPostRequest
{
    /**
     * The notification type. One of {@link \WlSdk\RsMailSid} constants.
     *
     * Only a notification that the clients get is accepted: the notifications of the staff and of the automated
     * marketing are refused.
     *
     * `null` when it is not passed: the request is then refused.
     *
     * @var int|null
     * @see \WlSdk\RsMailSid
     */
    public ?int $id_mail = 22;

    /**
     * Key of the business whose template is read or changed.
     *
     * `null` when it is not passed: the request is then refused.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the template.
     *
     * Required for a notification type that may have several templates in one business: the key of a template of
     * the
     * business, or of a template of the system, whose copy for the business is then read and changed. For any
     * other
     * notification type it is either `null` or the key of the template of the business.
     *
     * @var string|null
     */
    public ?string $k_mail_pattern = null;

    /**
     * The settings of the notification type to change. Keys are the names of the settings, as
     * {@link \WlSdk\Wl\Mail\Pattern\Edit\MailPatternEditorGetResponse::$a_template} returns them in `a_config`; a
     * setting that is not sent keeps its value.
     *
     * A setting whose name starts with `a_` is a list. The setting `a_before` is the list of the reminders, each
     * an
     * array with the integer `i_before` and the unit `id_duration_delay` (one of the constants `MINUTE`, `HOUR`
     * and
     * `DAY` of {@link \WlSdk\ADurationSid}). Any other setting is a string; `true` and `false` are taken as `'1'`
     * and `'0'`.
     * A list may have at most `LIST_MAX` items, and a string at most 1024 bytes.
     *
     * `null` to keep all the settings.
     *
     * @var array|null
     */
    public ?array $a_config = null;

    /**
     * The client types to whom the notification is sent, when {@link
     * \WlSdk\Wl\Mail\Pattern\Edit\MailPatternEditor} is
     * `true`. Each item is the key of an active client type of the business.
     *
     * `null` to keep the stored list.
     *
     * @var string[]|null
     */
    public ?array $a_login_type = null;

    /**
     * The client groups to whom the notification is sent, when {@link
     * \WlSdk\Wl\Mail\Pattern\Edit\MailPatternEditor} is
     * `true`. Each item is the key of a client group of the business.
     *
     * `null` to keep the stored list.
     *
     * @var string[]|null
     */
    public ?array $a_member_group = null;

    /**
     * The delay of the sending, in the units of {@link \WlSdk\Wl\Mail\Pattern\Edit\MailPatternEditor}.
     *
     * `null` to keep the stored delay.
     *
     * @var int|null
     */
    public ?int $i_delay = null;

    /**
     * The unit of the delay. One of {@link \WlSdk\ADurationSid} constants. `0` if the delay has no unit.
     *
     * `null` to keep the stored unit.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_duration_delay = null;

    /**
     * How a copy of the email is sent to the business. One of {@link \WlSdk\RsMailCopySid} constants. `0` if no
     * copy is
     * sent.
     *
     * `null` to keep the stored value.
     *
     * @var int|null
     * @see \WlSdk\RsMailCopySid
     */
    public ?int $id_mail_copy_business = null;

    /**
     * How a copy of the email is sent to the staff member. One of {@link \WlSdk\RsMailCopySid} constants. `0` if
     * no copy is
     * sent.
     *
     * `null` to keep the stored value.
     *
     * @var int|null
     * @see \WlSdk\RsMailCopySid
     */
    public ?int $id_mail_copy_staff = null;

    /**
     * `true` if the notification is sent only to the client types of {@link
     * \WlSdk\Wl\Mail\Pattern\Edit\MailPatternEditor},
     * `false` if it is not limited by the client type.
     *
     * `null` to keep the stored value.
     *
     * @var bool|null
     */
    public ?bool $is_login_type = null;

    /**
     * `true` if the notification is sent by email, `false` otherwise.
     *
     * `null` to keep the stored value.
     *
     * @var bool|null
     */
    public ?bool $is_mail = null;

    /**
     * `true` if the notification is sent only to the client groups of {@link
     * \WlSdk\Wl\Mail\Pattern\Edit\MailPatternEditor},
     * `false` if it is not limited by the client group.
     *
     * `null` to keep the stored value.
     *
     * @var bool|null
     */
    public ?bool $is_member_group = null;

    /**
     * `true` if the notification is sent as a push notification, `false` otherwise.
     *
     * `null` to keep the stored value.
     *
     * @var bool|null
     */
    public ?bool $is_push = null;

    /**
     * `true` to apply the change also to the notifications that are already planned to be sent, `false` to apply
     * it
     * only to the notifications planned after the change.
     *
     * `true` is accepted only for a template that the business already has, of a notification type that allows it.
     *
     * @var bool|null
     */
    public ?bool $is_send_affected = null;

    /**
     * `true` if the notification is sent by SMS, `false` otherwise.
     *
     * `null` to keep the stored value.
     *
     * @var bool|null
     */
    public ?bool $is_sms = null;

    /**
     * `true` if the business agrees that the SMS of the notification may cost more: it is longer than one SMS or
     * has
     * variables. `false` if the business did not agree: the change is then refused when the SMS may cost more and
     * the
     * business pays for such messages.
     *
     * @var bool|null
     */
    public ?bool $is_sms_confirm = null;

    /**
     * The addresses that get the copy of the email for the business, separated by commas.
     *
     * `null` to keep the stored value.
     *
     * @var string|null
     */
    public ?string $s_business_mail = null;

    /**
     * The name of the sender of the email.
     *
     * `null` to keep the stored value.
     *
     * @var string|null
     */
    public ?string $s_business_name = null;

    /**
     * The address to which the client replies.
     *
     * `null` to keep the stored value.
     *
     * @var string|null
     */
    public ?string $s_business_reply = null;

    /**
     * The description of the notification. Accepted only from a user who edits the templates of the system. At
     * most
     * 65535 bytes.
     *
     * `null` to keep the stored value.
     *
     * @var string|null
     */
    public ?string $s_describe = null;

    /**
     * The HTML of the email. A change of the HTML clears the design of the email made in the visual editor.
     *
     * `null` to keep the stored value.
     *
     * @var string|null
     */
    public ?string $s_html = null;

    /**
     * The text of the push notification.
     *
     * `null` to keep the stored value.
     *
     * @var string|null
     */
    public ?string $s_push = null;

    /**
     * The text of the SMS.
     *
     * `null` to keep the stored value.
     *
     * @var string|null
     */
    public ?string $s_sms = null;

    /**
     * The subject of the email.
     *
     * `null` to keep the stored value.
     *
     * @var string|null
     */
    public ?string $s_subject = null;

    /**
     * The plain text of the email. At most 102400 bytes.
     *
     * `null` to keep the stored value.
     *
     * @var string|null
     */
    public ?string $s_text = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_mail' => $this->id_mail,
            'k_business' => $this->k_business,
            'k_mail_pattern' => $this->k_mail_pattern,
            'a_config' => $this->a_config,
            'a_login_type' => $this->a_login_type,
            'a_member_group' => $this->a_member_group,
            'i_delay' => $this->i_delay,
            'id_duration_delay' => $this->id_duration_delay,
            'id_mail_copy_business' => $this->id_mail_copy_business,
            'id_mail_copy_staff' => $this->id_mail_copy_staff,
            'is_login_type' => $this->is_login_type,
            'is_mail' => $this->is_mail,
            'is_member_group' => $this->is_member_group,
            'is_push' => $this->is_push,
            'is_send_affected' => $this->is_send_affected,
            'is_sms' => $this->is_sms,
            'is_sms_confirm' => $this->is_sms_confirm,
            's_business_mail' => $this->s_business_mail,
            's_business_name' => $this->s_business_name,
            's_business_reply' => $this->s_business_reply,
            's_describe' => $this->s_describe,
            's_html' => $this->s_html,
            's_push' => $this->s_push,
            's_sms' => $this->s_sms,
            's_subject' => $this->s_subject,
            's_text' => $this->s_text,
            ],
            static fn ($v) => $v !== null
        );
    }
}
