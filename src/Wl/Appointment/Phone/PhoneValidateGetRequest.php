<?php

namespace WlSdk\Wl\Appointment\Phone;

class PhoneValidateGetRequest
{
    /**
     * Business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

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

    /**
     * Key of the client of the future booking.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'text_phone' => $this->text_phone,
            'uid' => $this->uid,
            ],
            static fn ($v) => $v !== null
        );
    }
}
