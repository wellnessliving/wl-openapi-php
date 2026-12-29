<?php

namespace WlSdk\Wl\Appointment\Book\Finish;

class FinishMultiplePostRequest
{
    /**
     * The payment type ID for each provider.
     *
     * * Keys refer to provider indexes.
     * * Values are one of the {@link \WlSdk\RsAppointmentPaySid} constants.
     *
     * This is a multi-provider equivalent of {@link \WlSdk\Wl\Appointment\Book\Finish\Finish}.
     *
     * @var int[]|null
     */
    public ?array $a_pay = null;

    /**
     * List of user keys to book appointments.
     * There may be empty values in this list, which means that this is a walk-in.
     *
     * @var string[]|null
     */
    public ?array $a_uid = null;

    /**
     * Data to create new users.
     * Specify this if `$uid` is empty.
     * The data must contain the next keys:
     *
     * @var array|null
     */
    public ?array $a_user = null;

    /**
     * If `true`, the client is a walk-in. Otherwise, this will be `false`.
     *
     * @var bool|null
     */
    public ?bool $is_walk_in = null;

    /**
     * The appointment key.
     * Specify this to reschedule a certain appointment.
     *
     * @var string|null
     */
    public ?string $k_appointment = null;

    /**
     * The business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Location to show available appointment booking schedule.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * The user key.
     *
     * This field is used if the client books for himself or for the relative.
     *
     * This field is incorrect to use for guest booking since in this case the client will be checked as a
     * relative.
     *
     * In case of a group booking or a guest booking, the key of the client who is making the booking is set here.
     *
     * @var string|null
     */
    public ?string $uid = null;

    /**
     * A list of answers for the questions from {@link
     * \WlSdk\Wl\Appointment\Book\Question\QuestionGetResponse::$a_question}.
     *
     * 1st dimension - provider index.
     * 2nd dimension - keys refer to hashes of the questions. Values refer to answers for the questions.
     *
     * @var string[][]|null
     */
    public ?array $a_answer = null;

    /**
     * All data required to book an appointment.
     *
     * @var array|null
     */
    public ?array $a_book_data = null;

    /**
     * Information for sending an appointment notification.
     *
     * The staff application sends every key of this list; a request of a client sends the channels of the
     * notification - `is_mail`, `is_push` and `is_sms` - and every other key is refused with the error
     * `notification-backend-only`, because the text of a notification, the file of the calendar and the tracking
     * of
     * a campaign are set in the staff application only.
     *
     * @var array|null
     */
    public ?array $a_notification = null;

    /**
     * The sum paid without tax for each provider.
     *
     * * Keys refer to provider indexes.
     * * Values are the paid amounts without tax.
     *
     * Only used for the following types of purchases:
     * * {@link \WlSdk\RsPurchaseItemSid}
     * * {@link \WlSdk\RsPurchaseItemSid}
     * * {@link \WlSdk\RsPurchaseItemSid}
     * * {@link \WlSdk\RsPurchaseItemSid}
     *
     * This is a multi-provider equivalent of {@link \WlSdk\Wl\Appointment\Book\Finish\Finish}.
     *
     * @var int[]|null
     */
    public ?array $a_paid = null;

    /**
     * Payment is not processed by this API.
     *
     * Use the following APIs for payment:
     * * {@link \WlSdk\Wl\Appointment\Book\Payment\Payment}
     * * {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentPost}
     * * {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultiple}
     *
     * @var array|null
     */
    public ?array $a_pay_form = null;

    /**
     * Payment is not processed by this API.
     *
     * Use the following APIs for payment:
     * * {@link \WlSdk\Wl\Appointment\Book\Payment\Payment}
     * * {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentPost}
     * * {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultiple}
     *
     * @var array|null
     */
    public ?array $a_payment_data = null;

    /**
     * The keys of purchased items.
     *
     * The first level of the array is the list of providers from the batch.
     * The second level of the array is the list of purchased items for this booking.
     *
     * If a purchased item was transferred, the transferred purchase item key is returned instead of the original
     * one.
     *
     * @var string[][]|null
     */
    public ?array $a_purchase_item = null;

    /**
     * The list of quiz response keys.
     * Key is quiz key.
     * Value is quiz response key.
     *
     * @var string[]|null
     */
    public ?array $a_quiz_response = null;

    /**
     * The mode type. One of the {@link \WlSdk\Wl\Mode\ModeSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Mode\ModeSid
     */
    public ?int $id_mode = null;

    /**
     * Determines whether multiple appointments have been booked in back-to-back mode.
     *
     * @var bool|null
     */
    public ?bool $is_back_to_back = null;

    /**
     * `true` to check a new series without an end against the other recurring appointments of its client before
     * anything
     * is booked. If they overlap, nothing is booked, and {@link
     * \WlSdk\Wl\Appointment\Book\Finish\FinishMultiplePostResponse::$a_recurring_clash} holds the warnings.
     * `false` to book without the check.
     *
     * Works only in the staff modes: in another mode the request is refused with the error `clash-check-access`.
     *
     * @var bool|null
     */
    public ?bool $is_clash_check = null;

    /**
     * This will be `true` when trying to make a test booking and rollback should be applied.
     * Otherwise, this will be `false`.
     *
     * If the flag is set to `true`, credit card requirement will be ignored during this check.
     *
     * @var bool|null
     */
    public ?bool $is_try = null;

    /**
     * The date that was not booked, which this booking books again: a key of the list "Dates not booked".
     *
     * When the booking is made, the row is resolved with the new appointment, whatever its date, time or staff
     * member.
     * A booking of one appointment resolves only a row of a date: the row that became the stop of its series
     * meanwhile stays
     * as it is. A recurring booking (`a_repeat`) is a new series and resolves the row of a stop as well; the
     * extend of a series
     * (`k_appointment_extend`) is not a new series and resolves only a row of a date.
     * A row that is not waiting for action, or is not a row of the business, stays as it is, and the booking is
     * made
     * all the same.
     * Works only in the staff modes: in another mode the request is refused with the error `skip-access`.
     * Not used for a test booking (`is_try`).
     * Omitted or empty if the booking does not book a date again.
     *
     * @var string|null
     */
    public ?string $k_skip = null;

    /**
     * Unique identifier of the wizard.
     *
     * @var string|null
     */
    public ?string $s_id = null;

    public function params(): array
    {
        return array_filter(
            [
            'a_pay' => $this->a_pay,
            'a_uid' => $this->a_uid,
            'a_user' => $this->a_user,
            'is_walk_in' => $this->is_walk_in,
            'k_appointment' => $this->k_appointment,
            'k_business' => $this->k_business,
            'k_location' => $this->k_location,
            'uid' => $this->uid,
            'a_answer' => $this->a_answer,
            'a_book_data' => $this->a_book_data,
            'a_notification' => $this->a_notification,
            'a_paid' => $this->a_paid,
            'a_pay_form' => $this->a_pay_form,
            'a_payment_data' => $this->a_payment_data,
            'a_purchase_item' => $this->a_purchase_item,
            'a_quiz_response' => $this->a_quiz_response,
            'id_mode' => $this->id_mode,
            'is_back_to_back' => $this->is_back_to_back,
            'is_clash_check' => $this->is_clash_check,
            'is_try' => $this->is_try,
            'k_skip' => $this->k_skip,
            's_id' => $this->s_id,
            ],
            static fn ($v) => $v !== null
        );
    }
}
