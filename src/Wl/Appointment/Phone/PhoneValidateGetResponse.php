<?php

namespace WlSdk\Wl\Appointment\Phone;

/**
 * Response from GET
 */
class PhoneValidateGetResponse
{
    /**
     * The phone number to call the client at.
     *
     * In the request, the number in any format, as the client types it. In the result, the number in the
     * international E.164 format, the same value that the booking stores for this number.
     * A number that is longer than 25 characters, the brackets and the spaces around the number not counted, is
     * not
     * valid.
     *
     * @var string|null
     */
    public ?string $text_phone = null;

    public function __construct(array $data)
    {
        $this->text_phone = isset($data['text_phone']) ? (string)$data['text_phone'] : null;
    }
}
