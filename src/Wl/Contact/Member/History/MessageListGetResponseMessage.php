<?php

namespace WlSdk\Wl\Contact\Member\History;

class MessageListGetResponseMessage
{
    /**
     * Date and time of the message, in UTC. For a sent e-mail it is the time when the e-mail was sent.
     *
     * @var string|null
     */
    public ?string $dtu_date = null;

    /**
     * Channel of the message: e-mail, SMS or push notification. One of {@link \WlSdk\Wl\Contact\ContactSid}
     * constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Contact\ContactSid
     */
    public ?int $id_contact_method = null;

    /**
     * Type of the message. One of {@link \WlSdk\RsMailSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsMailSid
     */
    public ?int $id_mail = null;

    /**
     * Status of an e-mail. One of {@link \WlSdk\RsMailHistorySid} constants.
     * `null` if the message is not an e-mail.
     *
     * @var int|null
     * @see \WlSdk\RsMailHistorySid
     */
    public ?int $id_mail_history = null;

    /**
     * Status of a push notification. One of {@link \WlSdk\Core\Push\StatusSid} constants.
     * `null` if the message is not a push notification.
     *
     * @var int|null
     * @see \WlSdk\Core\Push\StatusSid
     */
    public ?int $id_push_status = null;

    /**
     * Status of an SMS. One of {@link \WlSdk\Core\Sms\SmsStatusSid} constants.
     * `null` if the message is not an SMS.
     *
     * @var int|null
     * @see \WlSdk\Core\Sms\SmsStatusSid
     */
    public ?int $id_sms_status = null;

    /**
     * Key of the campaign that sent the message. `null` if the message was sent without a campaign.
     *
     * @var string|null
     */
    public ?string $k_mail_pattern_live = null;

    /**
     * Reason why the message was not delivered. An empty string if there is no such reason.
     *
     * @var string|null
     */
    public ?string $text_reason = null;

    /**
     * Title of the status of the message.
     *
     * @var string|null
     */
    public ?string $text_status = null;

    /**
     * Name of the message: the name of the campaign, of the automation or of the notification.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->dtu_date = isset($data['dtu_date']) ? (string)$data['dtu_date'] : null;
        $this->id_contact_method = isset($data['id_contact_method']) ? (int)$data['id_contact_method'] : null;
        $this->id_mail = isset($data['id_mail']) ? (int)$data['id_mail'] : null;
        $this->id_mail_history = isset($data['id_mail_history']) ? (int)$data['id_mail_history'] : null;
        $this->id_push_status = isset($data['id_push_status']) ? (int)$data['id_push_status'] : null;
        $this->id_sms_status = isset($data['id_sms_status']) ? (int)$data['id_sms_status'] : null;
        $this->k_mail_pattern_live = isset($data['k_mail_pattern_live']) ? (string)$data['k_mail_pattern_live'] : null;
        $this->text_reason = isset($data['text_reason']) ? (string)$data['text_reason'] : null;
        $this->text_status = isset($data['text_status']) ? (string)$data['text_status'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
