<?php

namespace WlSdk\Wl\Appointment\Phone;

class PhonePutRequest
{
    /**
     * Business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Visit key.
     *
     * Empty in a GET request means the default number for a future booking.
     *
     * @var string|null
     */
    public ?string $k_visit = null;

    /**
     * The scope of the change of the number of a recurring Phone Call.
     *
     * {@link \WlSdk\Wl\Appointment\Edit\EditRangeSid} (the default) changes the number of the visit alone.
     * {@link \WlSdk\Wl\Appointment\Edit\EditRangeSid} changes the number of the visit and of the following visits
     * of its recurring
     * series, see `i_forward` of the GET request. Other values are not accepted.
     *
     * @var int|null
     * @see \WlSdk\Wl\Appointment\Edit\EditRangeSid
     */
    public ?int $id_edit_range = null;

    /**
     * The phone number.
     *
     * In a PUT request, the number in any format. In results, the number in the standard form.
     * `null` if there is no number or the booking is not a Phone Call.
     *
     * @var string|null
     */
    public ?string $text_phone = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_visit' => $this->k_visit,
            'id_edit_range' => $this->id_edit_range,
            'text_phone' => $this->text_phone,
            ],
            static fn ($v) => $v !== null
        );
    }
}
