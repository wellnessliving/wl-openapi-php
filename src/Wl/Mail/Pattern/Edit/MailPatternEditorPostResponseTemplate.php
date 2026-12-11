<?php

namespace WlSdk\Wl\Mail\Pattern\Edit;

class MailPatternEditorPostResponseTemplate
{
    /**
     * The settings of the notification type: keys are the names of the settings, values are their values. A
     * setting that the template does not store has its default value. See
     * {@link \WlSdk\Wl\Mail\Pattern\Edit\MailPatternEditor} for the form of the values.
     *
     * @var array|null
     */
    public ?array $a_config = null;

    /**
     * The keys of the client types to whom the notification is sent.
     *
     * @var string[]|null
     */
    public ?array $a_login_type = null;

    /**
     * The keys of the client groups to whom the notification is sent.
     *
     * @var string[]|null
     */
    public ?array $a_member_group = null;

    /**
     * The delay of the sending, in the units of `id_duration_delay`.
     *
     * @var int|null
     */
    public ?int $i_delay = null;

    /**
     * The unit of the delay. One of {@link \WlSdk\ADurationSid} constants. `0` if the delay has no unit.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_duration_delay = null;

    /**
     * How a copy of the email is sent to the business. One of {@link \WlSdk\RsMailCopySid} constants. `0` if no
     * copy
     * is sent.
     *
     * @var int|null
     * @see \WlSdk\RsMailCopySid
     */
    public ?int $id_mail_copy_business = null;

    /**
     * How a copy of the email is sent to the staff member. One of {@link \WlSdk\RsMailCopySid} constants. `0` if
     * no
     * copy is sent.
     *
     * @var int|null
     * @see \WlSdk\RsMailCopySid
     */
    public ?int $id_mail_copy_staff = null;

    /**
     * `true` if the notification is sent only to the client types of `a_login_type`.
     *
     * @var bool|null
     */
    public ?bool $is_login_type = null;

    /**
     * `true` if the notification is sent by email.
     *
     * @var bool|null
     */
    public ?bool $is_mail = null;

    /**
     * `true` if the notification is sent only to the client groups of `a_member_group`.
     *
     * @var bool|null
     */
    public ?bool $is_member_group = null;

    /**
     * `true` if the notification is sent as a push notification.
     *
     * @var bool|null
     */
    public ?bool $is_push = null;

    /**
     * `true` if the notification is sent by SMS.
     *
     * @var bool|null
     */
    public ?bool $is_sms = null;

    /**
     * The addresses that get the copy of the email for the business.
     *
     * @var string|null
     */
    public ?string $s_business_mail = null;

    /**
     * The name of the sender of the email.
     *
     * @var string|null
     */
    public ?string $s_business_name = null;

    /**
     * The address to which the client replies.
     *
     * @var string|null
     */
    public ?string $s_business_reply = null;

    /**
     * The description of the notification.
     *
     * @var string|null
     */
    public ?string $s_describe = null;

    /**
     * The HTML of the email.
     *
     * @var string|null
     */
    public ?string $s_html = null;

    /**
     * The text of the push notification.
     *
     * @var string|null
     */
    public ?string $s_push = null;

    /**
     * The text of the SMS.
     *
     * @var string|null
     */
    public ?string $s_sms = null;

    /**
     * The subject of the email.
     *
     * @var string|null
     */
    public ?string $s_subject = null;

    /**
     * The plain text of the email.
     *
     * @var string|null
     */
    public ?string $s_text = null;

    public function __construct(array $data)
    {
        $this->a_config = isset($data['a_config']) ? (array)$data['a_config'] : null;
        $this->a_login_type = isset($data['a_login_type']) ? (array)$data['a_login_type'] : null;
        $this->a_member_group = isset($data['a_member_group']) ? (array)$data['a_member_group'] : null;
        $this->i_delay = isset($data['i_delay']) ? (int)$data['i_delay'] : null;
        $this->id_duration_delay = isset($data['id_duration_delay']) ? (int)$data['id_duration_delay'] : null;
        $this->id_mail_copy_business = isset($data['id_mail_copy_business']) ? (int)$data['id_mail_copy_business'] : null;
        $this->id_mail_copy_staff = isset($data['id_mail_copy_staff']) ? (int)$data['id_mail_copy_staff'] : null;
        $this->is_login_type = isset($data['is_login_type']) ? (bool)$data['is_login_type'] : null;
        $this->is_mail = isset($data['is_mail']) ? (bool)$data['is_mail'] : null;
        $this->is_member_group = isset($data['is_member_group']) ? (bool)$data['is_member_group'] : null;
        $this->is_push = isset($data['is_push']) ? (bool)$data['is_push'] : null;
        $this->is_sms = isset($data['is_sms']) ? (bool)$data['is_sms'] : null;
        $this->s_business_mail = isset($data['s_business_mail']) ? (string)$data['s_business_mail'] : null;
        $this->s_business_name = isset($data['s_business_name']) ? (string)$data['s_business_name'] : null;
        $this->s_business_reply = isset($data['s_business_reply']) ? (string)$data['s_business_reply'] : null;
        $this->s_describe = isset($data['s_describe']) ? (string)$data['s_describe'] : null;
        $this->s_html = isset($data['s_html']) ? (string)$data['s_html'] : null;
        $this->s_push = isset($data['s_push']) ? (string)$data['s_push'] : null;
        $this->s_sms = isset($data['s_sms']) ? (string)$data['s_sms'] : null;
        $this->s_subject = isset($data['s_subject']) ? (string)$data['s_subject'] : null;
        $this->s_text = isset($data['s_text']) ? (string)$data['s_text'] : null;
    }
}
