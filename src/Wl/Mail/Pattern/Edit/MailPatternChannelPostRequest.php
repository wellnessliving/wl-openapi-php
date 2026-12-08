<?php

namespace WlSdk\Wl\Mail\Pattern\Edit;

class MailPatternChannelPostRequest
{
    /**
     * The notification type.
     *
     * One of {@link \WlSdk\RsMailSid} constants. It must be a type of the pages of the client notifications, of
     * the staff
     * notifications or of the business notifications.
     *
     * @var int|null
     * @see \WlSdk\RsMailSid
     */
    public ?int $id_mail = 22;

    /**
     * What to turn on or off.
     *
     * `ALL` - the whole notification, `MAIL` - the email channel, `PUSH` - the push channel, `SMS` - the SMS
     * channel.
     * A channel that the notification type does not have is not accepted.
     *
     * @var int|null
     * @see \WlSdk\RsMailFormSid
     */
    public ?int $id_mail_form = null;

    /**
     * `true` to turn on, `false` to turn off.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * Whether the user has confirmed turning the SMS channel on.
     *
     * Read only when the SMS channel is turned on. See {@link
     * \WlSdk\Wl\Mail\Pattern\Edit\MailPatternChannelPostResponse::$is_sms_need_attention}.
     *
     * @var bool|null
     */
    public ?bool $is_sms_confirm = null;

    /**
     * Key of the business.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the settings of the notification.
     *
     * On the input: key of the variant of the notification, as {@link
     * \WlSdk\Wl\Mail\Pattern\Edit\MailPatternChannelList} gives it. Required
     * for a notification type with variants and not read for other types.
     *
     * On the output: key of the settings of the notification of the business. Empty when the business has no
     * settings of its own for the notification, because nothing was saved.
     *
     * @var string|null
     */
    public ?string $k_mail_pattern = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_mail' => $this->id_mail,
            'id_mail_form' => $this->id_mail_form,
            'is_active' => $this->is_active,
            'is_sms_confirm' => $this->is_sms_confirm,
            'k_business' => $this->k_business,
            'k_mail_pattern' => $this->k_mail_pattern,
            ],
            static fn ($v) => $v !== null
        );
    }
}
