<?php

namespace WlSdk\Wl\Appointment\Book\Finish;

/**
 * Response from GET
 */
class FinishGetResponse
{
    /**
     * Information for sending an appointment notification.
     *
     * The staff application sends every key of this list; a request of a client sends the channels of the
     * notification - `is_mail`, `is_push` and `is_sms` - and every other key is refused with the error
     * `notification-backend-only`, because the text of a notification, the file of the calendar and the tracking
     * of
     * a campaign are set in the staff application only.
     *
     * @var FinishGetResponseNotification|null
     */
    public ?FinishGetResponseNotification $a_notification = null;

    /**
     * Location to show available appointment booking schedule.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    public function __construct(array $data)
    {
        $this->a_notification = isset($data['a_notification']) ? new FinishGetResponseNotification((array)$data['a_notification']) : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
    }
}
