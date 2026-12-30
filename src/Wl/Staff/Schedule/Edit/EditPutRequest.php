<?php

namespace WlSdk\Wl\Staff\Schedule\Edit;

class EditPutRequest
{
    /**
     * The new list of the services that the staff member provides in the working hours.
     *
     * A non-empty list replaces the services of every selected period. `null` or an empty list to keep the
     * services,
     * except when {@link \WlSdk\Wl\Staff\Schedule\Edit\Edit} is set.
     *
     * @var string[]|null
     */
    public ?array $a_service = null;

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
     * The new end time of the working hours, in the `HH:MM:SS` format.
     *
     * `null` to keep the end time.
     *
     * @var string|null
     */
    public ?string $dt_end_time = null;

    /**
     * The new start time of the working hours, in the `HH:MM:SS` format.
     *
     * `null` to keep the start time.
     *
     * @var string|null
     */
    public ?string $dt_start_time = null;

    /**
     * The text of the email to the clients, in HTML. At most 1048576 bytes.
     *
     * `null` to take the text of the email template of the business.
     *
     * @var string|null
     */
    public ?string $html_mail = null;

    /**
     * Whether the appointments that the new working hours leave out are cancelled.
     *
     * `false` to keep them.
     *
     * @var bool|null
     */
    public ?bool $is_appointment_cancel = null;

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
     * Whether the staff member provides all the services in the working hours.
     *
     * `true` for all the services; then {@link \WlSdk\Wl\Staff\Schedule\Edit\Edit} must be empty. `false` together
     * with a list of
     * {@link \WlSdk\Wl\Staff\Schedule\Edit\Edit} for the services of that list. `null` to keep the services.
     *
     * @var bool|null
     */
    public ?bool $is_service_all = null;

    /**
     * The business of the working hours.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The new location of the working hours.
     *
     * `null` to keep the location.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * The subject of the email to the clients. At most 65535 bytes.
     *
     * `null` to take the subject of the email template of the business.
     *
     * @var string|null
     */
    public ?string $text_mail_subject = null;

    /**
     * The new note of the working hours. At most 1024 characters.
     *
     * `null` to keep the note, an empty string to remove it.
     *
     * @var string|null
     */
    public ?string $text_note = null;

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
            'a_service' => $this->a_service,
            'a_staff_period' => $this->a_staff_period,
            'dl_end' => $this->dl_end,
            'dl_start' => $this->dl_start,
            'dt_end_time' => $this->dt_end_time,
            'dt_start_time' => $this->dt_start_time,
            'html_mail' => $this->html_mail,
            'is_appointment_cancel' => $this->is_appointment_cancel,
            'is_inform_mail' => $this->is_inform_mail,
            'is_inform_sms' => $this->is_inform_sms,
            'is_service_all' => $this->is_service_all,
            'k_business' => $this->k_business,
            'k_location' => $this->k_location,
            'text_mail_subject' => $this->text_mail_subject,
            'text_note' => $this->text_note,
            'text_sms' => $this->text_sms,
            ],
            static fn ($v) => $v !== null
        );
    }
}
