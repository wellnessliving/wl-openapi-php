<?php

namespace WlSdk\Wl\Mail\Pattern\Edit;

class MailPatternChannelListGetResponseMail
{
    /**
     * Whether the notification type has the email channel.
     *
     * @var bool|null
     */
    public ?bool $has_mail = null;

    /**
     * Whether the notification type has the push channel.
     *
     * @var bool|null
     */
    public ?bool $has_push = null;

    /**
     * Whether the notification type has the SMS channel.
     *
     * @var bool|null
     */
    public ?bool $has_sms = null;

    /**
     * Delay of the variant, in the units of `id_duration_delay`. Only for a notification type with variants.
     *
     * @var int|null
     */
    public ?int $i_delay = null;

    /**
     * Unit of the delay of the variant. One of {@link \WlSdk\ADurationSid} constants. `null` for a variant without
     * a
     * delay. Only for a notification type with variants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_duration_delay = null;

    /**
     * The notification type. One of {@link \WlSdk\RsMailSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsMailSid
     */
    public ?int $id_mail = null;

    /**
     * The group of the notification on the page. One of {@link \WlSdk\RsMailGroupSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsMailGroupSid
     */
    public ?int $id_mail_group = null;

    /**
     * Whether the email channel is shown on. `false` also when the whole notification is off.
     *
     * @var bool|null
     */
    public ?bool $is_mail = null;

    /**
     * Whether the whole notification is off.
     *
     * @var bool|null
     */
    public ?bool $is_off = null;

    /**
     * Whether the push channel is shown on. `false` also when the whole notification is off, and when the
     * notification type has no push channel.
     *
     * @var bool|null
     */
    public ?bool $is_push = null;

    /**
     * Whether the SMS channel is shown on. `false` also when the whole notification is off, when the notification
     * type has no SMS channel, and for a business on trial that has not changed the notification yet.
     *
     * @var bool|null
     */
    public ?bool $is_sms = null;

    /**
     * Key of the settings of the notification: of the business, or of the system variant that the business
     * sends. Pass it to {@link \WlSdk\Wl\Mail\Pattern\Edit\MailPatternChannel} for a notification type with
     * variants. Empty when the
     * business has no settings of its own for a notification type without variants.
     *
     * @var string|null
     */
    public ?string $k_mail_pattern = null;

    /**
     * Title of the group of the notification.
     *
     * @var string|null
     */
    public ?string $text_mail_group = null;

    /**
     * Title of the notification.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->has_mail = isset($data['has_mail']) ? (bool)$data['has_mail'] : null;
        $this->has_push = isset($data['has_push']) ? (bool)$data['has_push'] : null;
        $this->has_sms = isset($data['has_sms']) ? (bool)$data['has_sms'] : null;
        $this->i_delay = isset($data['i_delay']) ? (int)$data['i_delay'] : null;
        $this->id_duration_delay = isset($data['id_duration_delay']) ? (int)$data['id_duration_delay'] : null;
        $this->id_mail = isset($data['id_mail']) ? (int)$data['id_mail'] : null;
        $this->id_mail_group = isset($data['id_mail_group']) ? (int)$data['id_mail_group'] : null;
        $this->is_mail = isset($data['is_mail']) ? (bool)$data['is_mail'] : null;
        $this->is_off = isset($data['is_off']) ? (bool)$data['is_off'] : null;
        $this->is_push = isset($data['is_push']) ? (bool)$data['is_push'] : null;
        $this->is_sms = isset($data['is_sms']) ? (bool)$data['is_sms'] : null;
        $this->k_mail_pattern = isset($data['k_mail_pattern']) ? (string)$data['k_mail_pattern'] : null;
        $this->text_mail_group = isset($data['text_mail_group']) ? (string)$data['text_mail_group'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
