<?php

namespace WlSdk\Wl\Mail\Campaign;

class CampaignListGetResponseCampaign
{
    /**
     * Date and time when the campaign was created, in the time zone of the business.
     *
     * @var string|null
     */
    public ?string $dtl_create = null;

    /**
     * Date and time when the campaign was sent or is to be sent, in the time zone of the business.
     *
     * @var string|null
     */
    public ?string $dtl_send = null;

    /**
     * Number of the bounced e-mails. `0` for an SMS or a push notification campaign.
     *
     * @var int|null
     */
    public ?int $i_bounced = null;

    /**
     * Number of the clicks on the links of the e-mails, several clicks of one recipient included. `0` for an SMS
     * or a push notification campaign.
     *
     * @var int|null
     */
    public ?int $i_click_total = null;

    /**
     * Number of the recipients who clicked on a link of the e-mail. `0` for an SMS or a push notification
     * campaign.
     *
     * @var int|null
     */
    public ?int $i_click_unique = null;

    /**
     * Number of the delivered messages.
     *
     * @var int|null
     */
    public ?int $i_delivered = null;

    /**
     * Number of the messages that were not delivered.
     *
     * @var int|null
     */
    public ?int $i_fail = null;

    /**
     * Number of the opened e-mails. `0` for an SMS or a push notification campaign.
     *
     * @var int|null
     */
    public ?int $i_open = null;

    /**
     * Number of the recipients of the campaign.
     *
     * @var int|null
     */
    public ?int $i_recipient = null;

    /**
     * Number of the recipients who unsubscribed by the link of the e-mail. `0` for an SMS or a push notification
     * campaign.
     *
     * @var int|null
     */
    public ?int $i_unsubscribe = null;

    /**
     * Channel of the campaign. One of {@link \WlSdk\RsMailFormSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsMailFormSid
     */
    public ?int $id_form = null;

    /**
     * Status of the campaign. One of {@link \WlSdk\Wl\Mail\Campaign\MailCampaignStatusSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Mail\Campaign\MailCampaignStatusSid
     */
    public ?int $id_status = null;

    /**
     * Key of the campaign.
     *
     * @var string|null
     */
    public ?string $k_mail_pattern_live = null;

    /**
     * Subject of the campaign as it is stored, the merge tags not replaced. It may be empty, above all for an SMS
     * or a push notification campaign.
     *
     * @var string|null
     */
    public ?string $text_subject = null;

    /**
     * Name of the campaign.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    /**
     * Key of the user who created the campaign.
     *
     * `null` if the campaign was created by the system, or the user does not exist any more.
     *
     * @var string|null
     */
    public ?string $uid_create = null;

    public function __construct(array $data)
    {
        $this->dtl_create = isset($data['dtl_create']) ? (string)$data['dtl_create'] : null;
        $this->dtl_send = isset($data['dtl_send']) ? (string)$data['dtl_send'] : null;
        $this->i_bounced = isset($data['i_bounced']) ? (int)$data['i_bounced'] : null;
        $this->i_click_total = isset($data['i_click_total']) ? (int)$data['i_click_total'] : null;
        $this->i_click_unique = isset($data['i_click_unique']) ? (int)$data['i_click_unique'] : null;
        $this->i_delivered = isset($data['i_delivered']) ? (int)$data['i_delivered'] : null;
        $this->i_fail = isset($data['i_fail']) ? (int)$data['i_fail'] : null;
        $this->i_open = isset($data['i_open']) ? (int)$data['i_open'] : null;
        $this->i_recipient = isset($data['i_recipient']) ? (int)$data['i_recipient'] : null;
        $this->i_unsubscribe = isset($data['i_unsubscribe']) ? (int)$data['i_unsubscribe'] : null;
        $this->id_form = isset($data['id_form']) ? (int)$data['id_form'] : null;
        $this->id_status = isset($data['id_status']) ? (int)$data['id_status'] : null;
        $this->k_mail_pattern_live = isset($data['k_mail_pattern_live']) ? (string)$data['k_mail_pattern_live'] : null;
        $this->text_subject = isset($data['text_subject']) ? (string)$data['text_subject'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
        $this->uid_create = isset($data['uid_create']) ? (string)$data['uid_create'] : null;
    }
}
