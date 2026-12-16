<?php

namespace WlSdk\Wl\Appointment\Phone;

/**
 * Response from GET
 */
class PhoneGetResponse
{
    /**
     * The local date of the last visit that a change of the number for this and all following sessions would
     * change,
     * in MySQL format.
     *
     * An empty string if `is_forward_endless` is `true`, or if the current user may not change the number now.
     *
     * @var string|null
     */
    public ?string $dl_forward_last = null;

    /**
     * How many visits a change of the number for this and all following sessions would change, the visit itself
     * included.
     *
     * The following visits are the visits of the same client in the same recurring series that have a later date
     * than
     * the visit and have not started, are not cancelled, are Phone Calls and whose number the current user may
     * change.
     * `1` if the visit is not in a recurring series or is a walk-in visit. `0` if the current user may not change
     * the
     * number of the visit now, or if the visit is not a Phone Call.
     *
     * @var int|null
     */
    public ?int $i_forward = null;

    /**
     * How many visits of `i_forward` have a number different from the number of the visit.
     *
     * A visit without a number differs from a visit with one; two visits without a number do not differ.
     *
     * @var int|null
     */
    public ?int $i_forward_different = null;

    /**
     * `true` if the visit is in a recurring series that has no end and still adds sessions.
     *
     * Then the change of the number for this and all following sessions also reaches the sessions that the series
     * adds later. `false` for a walk-in visit, for a series that has no end but is cancelled (it adds no
     * sessions),
     * or if the current user may not change the number now.
     *
     * @var bool|null
     */
    public ?bool $is_forward_endless = null;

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
        $this->dl_forward_last = isset($data['dl_forward_last']) ? (string)$data['dl_forward_last'] : null;
        $this->i_forward = isset($data['i_forward']) ? (int)$data['i_forward'] : null;
        $this->i_forward_different = isset($data['i_forward_different']) ? (int)$data['i_forward_different'] : null;
        $this->is_forward_endless = isset($data['is_forward_endless']) ? (bool)$data['is_forward_endless'] : null;
        $this->text_phone = isset($data['text_phone']) ? (string)$data['text_phone'] : null;
    }
}
