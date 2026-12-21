<?php

namespace WlSdk\Wl\Mail\Campaign;

class CampaignRecipientListGetResponseRecipient
{
    /**
     * Date and time of the message record, in UTC.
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
     * Full name of the recipient. An empty string if the user does not exist any more.
     *
     * @var string|null
     */
    public ?string $text_name = null;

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
     * Key of the recipient.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function __construct(array $data)
    {
        $this->dtu_date = isset($data['dtu_date']) ? (string)$data['dtu_date'] : null;
        $this->id_contact_method = isset($data['id_contact_method']) ? (int)$data['id_contact_method'] : null;
        $this->id_mail_history = isset($data['id_mail_history']) ? (int)$data['id_mail_history'] : null;
        $this->id_push_status = isset($data['id_push_status']) ? (int)$data['id_push_status'] : null;
        $this->id_sms_status = isset($data['id_sms_status']) ? (int)$data['id_sms_status'] : null;
        $this->text_name = isset($data['text_name']) ? (string)$data['text_name'] : null;
        $this->text_reason = isset($data['text_reason']) ? (string)$data['text_reason'] : null;
        $this->text_status = isset($data['text_status']) ? (string)$data['text_status'] : null;
        $this->uid = isset($data['uid']) ? (string)$data['uid'] : null;
    }
}
