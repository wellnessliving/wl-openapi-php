<?php

namespace WlSdk\Wl\Appointment\Phone;

/**
 * Response from PUT
 */
class PhonePutResponse
{
    /**
     * Keys of the visits whose number the change covered, in the order of their date. The visit itself is the
     * first.
     *
     * With {@link \WlSdk\Wl\Appointment\Edit\EditRangeSid}, the visit alone. With {@link
     * \WlSdk\Wl\Appointment\Edit\EditRangeSid}, the visit and the following
     * visits of its recurring series that the change covered, also those that already had the new number.
     *
     * @var int[]|null
     */
    public ?array $a_visit_change = null;

    /**
     * How many visits the change of the number covered, the visit itself included.
     *
     * @var int|null
     */
    public ?int $i_visit_change = null;

    /**
     * The phone number.
     *
     * In a PUT request, the number in any format. In results, the number in the standard form.
     * `null` if there is no number or the booking is not a Phone Call.
     *
     * @var string|null
     */
    public ?string $text_phone = null;

    public function __construct(array $data)
    {
        $this->a_visit_change = isset($data['a_visit_change']) ? (array)$data['a_visit_change'] : null;
        $this->i_visit_change = isset($data['i_visit_change']) ? (int)$data['i_visit_change'] : null;
        $this->text_phone = isset($data['text_phone']) ? (string)$data['text_phone'] : null;
    }
}
