<?php

namespace WlSdk\Wl\Appointment\Book\Finish;

/**
 * Response from POST
 */
class FinishMultiplePostResponse
{
    /**
     * The booked appointments. Every element has the keys:
     *
     * An element may hold other keys, which depend on the way of the booking and are not a part of the contract.
     *
     * @var FinishMultiplePostResponseAppointment[]|null
     */
    public ?array $a_appointment = null;

    /**
     * The activity IDs of bookings that have been made.
     *
     * @var string[]|null
     */
    public ?array $a_login_activity_visit = null;

    /**
     * The clients of the booking who already have a recurring appointment at the time of a new series without an
     * end. The
     * staff member is asked whether to book anyway.
     *
     * Filled only if {@link \WlSdk\Wl\Appointment\Book\Finish\FinishMultiple} is `true`. If it is not empty,
     * nothing is booked and no client is created. To book
     * anyway, the same request is sent without this flag.
     * Every element has the keys:
     *
     * @var FinishMultiplePostResponseRecurringClash[]|null
     */
    public ?array $a_recurring_clash = null;

    /**
     * The visit IDs.
     *
     * @var string[]|null
     */
    public ?array $a_visit = null;

    /**
     * Keys of booked visits.
     *
     * Structured into a two-dimensional array.
     * 1st dimension - providers; 2nd dimension - visit keys inside a provider.
     *
     * @var string[][]|null
     */
    public ?array $a_visit_provider = null;

    /**
     * The position of the entry of `a_provider` of `a_book_data` whose phone number `text_phone` is refused with
     * the
     * `phone-invalid` error, counted from `0` as `i_provider_parent` counts.
     *
     * When several numbers are not valid, only the entry refused first is named. The number of every entry is
     * checked
     * by Twilio Lookup before the format of the number of any entry is checked, so an entry whose number Twilio
     * refuses
     * is named before an earlier entry whose number has a wrong format.
     * `null` on success and for any other error.
     *
     * @var int|null
     */
    public ?int $i_provider_error = null;

    public function __construct(array $data)
    {
        $this->a_appointment = isset($data['a_appointment']) ? array_map(static fn ($item) => new FinishMultiplePostResponseAppointment((array)$item), (array)$data['a_appointment']) : null;
        $this->a_login_activity_visit = isset($data['a_login_activity_visit']) ? (array)$data['a_login_activity_visit'] : null;
        $this->a_recurring_clash = isset($data['a_recurring_clash']) ? array_map(static fn ($item) => new FinishMultiplePostResponseRecurringClash((array)$item), (array)$data['a_recurring_clash']) : null;
        $this->a_visit = isset($data['a_visit']) ? (array)$data['a_visit'] : null;
        $this->a_visit_provider = isset($data['a_visit_provider']) ? (array)$data['a_visit_provider'] : null;
        $this->i_provider_error = isset($data['i_provider_error']) ? (int)$data['i_provider_error'] : null;
    }
}
