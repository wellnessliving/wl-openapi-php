<?php

namespace WlSdk\Wl\Appointment\Info;

class InfoGetResponseRequestAnswer
{
    /**
     * How the request was answered: accepted or denied. One of {@link \WlSdk\RsAppointmentRequestSid} constants,
     * `APPROVE` or `DENY`.
     *
     * @var int|null
     * @see \WlSdk\RsAppointmentRequestSid
     */
    public ?int $id_request_status = null;

    /**
     * Full name of the user who answered, `null` if the answer came without a user.
     *
     * @var string|null
     */
    public ?string $text_name = null;

    /**
     * Key of the user who answered, a staff member of the appointment as a rule, `null` if the answer came
     * without a user.
     *
     * @var string|null
     */
    public ?string $uid_answer = null;

    public function __construct(array $data)
    {
        $this->id_request_status = isset($data['id_request_status']) ? (int)$data['id_request_status'] : null;
        $this->text_name = isset($data['text_name']) ? (string)$data['text_name'] : null;
        $this->uid_answer = isset($data['uid_answer']) ? (string)$data['uid_answer'] : null;
    }
}
