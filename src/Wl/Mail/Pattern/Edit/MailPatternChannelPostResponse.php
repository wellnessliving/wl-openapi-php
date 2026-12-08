<?php

namespace WlSdk\Wl\Mail\Pattern\Edit;

/**
 * Response from POST
 */
class MailPatternChannelPostResponse
{
    /**
     * Whether the email channel is shown on.
     *
     * `false` also when the whole notification is off.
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
     * Whether the push channel is shown on.
     *
     * `false` also when the whole notification is off, and when the notification type has no push channel.
     *
     * @var bool|null
     */
    public ?bool $is_push = null;

    /**
     * Whether the SMS channel is shown on.
     *
     * `false` also when the whole notification is off, when the notification type has no SMS channel, and for a
     * business on trial that has not changed the notification yet.
     *
     * @var bool|null
     */
    public ?bool $is_sms = null;

    /**
     * Whether turning the SMS channel on needs a confirmation of the user.
     *
     * `true` when the text of the SMS is longer than one message or holds a variable, so that it may be charged as
     * several messages, and {@link \WlSdk\Wl\Mail\Pattern\Edit\MailPatternChannel} is `false`. Nothing is saved
     * then: send
     * the request again with {@link \WlSdk\Wl\Mail\Pattern\Edit\MailPatternChannel} set to `true` after the user
     * agrees.
     *
     * @var bool|null
     */
    public ?bool $is_sms_need_attention = null;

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

    public function __construct(array $data)
    {
        $this->is_mail = isset($data['is_mail']) ? (bool)$data['is_mail'] : null;
        $this->is_off = isset($data['is_off']) ? (bool)$data['is_off'] : null;
        $this->is_push = isset($data['is_push']) ? (bool)$data['is_push'] : null;
        $this->is_sms = isset($data['is_sms']) ? (bool)$data['is_sms'] : null;
        $this->is_sms_need_attention = isset($data['is_sms_need_attention']) ? (bool)$data['is_sms_need_attention'] : null;
        $this->k_mail_pattern = isset($data['k_mail_pattern']) ? (string)$data['k_mail_pattern'] : null;
    }
}
