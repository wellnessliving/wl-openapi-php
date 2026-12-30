<?php

namespace WlSdk\Wl\Appointment\Book\Finish;

class FinishMultiplePostResponseRecurringClash
{
    /**
     * The full name of the client.
     *
     * @var string|null
     */
    public ?string $text_client = null;

    /**
     * The warning to show to the staff member. It holds the name of the client.
     *
     * @var string|null
     */
    public ?string $text_message = null;

    public function __construct(array $data)
    {
        $this->text_client = isset($data['text_client']) ? (string)$data['text_client'] : null;
        $this->text_message = isset($data['text_message']) ? (string)$data['text_message'] : null;
    }
}
