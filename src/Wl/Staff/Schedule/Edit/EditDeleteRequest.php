<?php

namespace WlSdk\Wl\Staff\Schedule\Edit;

class EditDeleteRequest
{
    /**
     * The working hours to change or delete. All of them must be of one staff member and of one location.
     *
     * @var string[]|null
     */
    public ?array $a_staff_period = null;

    /**
     * The last day of the range, in the local time of the location of the working hours, in the `YYYY-MM-DD`
     * format.
     *
     * `null` or an empty string to apply the change up to the end of each of the working hours.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * The first day of the range, in the local time of the location of the working hours, in the `YYYY-MM-DD`
     * format.
     *
     * `null` or an empty string for today.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * The text of the email to the clients, in HTML. At most 1048576 bytes.
     *
     * `null` to take the text of the email template of the business.
     *
     * @var string|null
     */
    public ?string $html_mail = null;

    /**
     * Whether the clients of the impacted appointments are told by email.
     *
     * @var bool|null
     */
    public ?bool $is_inform_mail = null;

    /**
     * Whether the clients of the impacted appointments are told by SMS.
     *
     * @var bool|null
     */
    public ?bool $is_inform_sms = null;

    /**
     * The business of the working hours.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The subject of the email to the clients. At most 65535 bytes.
     *
     * `null` to take the subject of the email template of the business.
     *
     * @var string|null
     */
    public ?string $text_mail_subject = null;

    /**
     * The text of the SMS to the clients. At most 65000 bytes.
     *
     * `null` to take the text of the SMS template of the business.
     *
     * @var string|null
     */
    public ?string $text_sms = null;

    public function params(): array
    {
        return array_filter(
            [
            'a_staff_period' => $this->a_staff_period,
            'dl_end' => $this->dl_end,
            'dl_start' => $this->dl_start,
            'html_mail' => $this->html_mail,
            'is_inform_mail' => $this->is_inform_mail,
            'is_inform_sms' => $this->is_inform_sms,
            'k_business' => $this->k_business,
            'text_mail_subject' => $this->text_mail_subject,
            'text_sms' => $this->text_sms,
            ],
            static fn ($v) => $v !== null
        );
    }
}
