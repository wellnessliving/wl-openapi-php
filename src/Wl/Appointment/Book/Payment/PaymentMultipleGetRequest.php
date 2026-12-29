<?php

namespace WlSdk\Wl\Appointment\Book\Payment;

class PaymentMultipleGetRequest
{
    /**
     * The booking process information:
     *
     *
     * Set this field value for GET requests.
     *
     * @var array|null
     */
    public ?array $a_book_data = null;

    /**
     * List of user keys to book appointments.
     * There may be empty values in this list, which means that this is a walk-in.
     *
     * @var string[]|null
     */
    public ?array $a_uid = null;

    /**
     * The ID of the source mode. One of the {@link \WlSdk\Wl\Mode\ModeSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Mode\ModeSid
     */
    public ?int $id_mode = null;

    /**
     * If `true`, the client is a walk-in. Otherwise, this will be `false`.
     *
     * @var bool|null
     */
    public ?bool $is_walk_in = null;

    /**
     * Location to show available appointment booking schedule.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * The key of an appointment visit that is already booked, to price the payment for this visit.
     * Empty to price the payment for a new booking.
     *
     * When it is passed, the payment is priced as {@link \WlSdk\Wl\Catalog\Payment\Payment} charges this visit:
     * * The drop-in of the service is the appointment of the visit. It is listed in
     *   {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$a_purchase} and {@link
     * \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$a_purchase_provider} under the key
     *   in the format `id_purchase_item-k_id`, where `id_purchase_item` is {@link \WlSdk\RsPurchaseItemSid}
     *   and `k_id` is the key of the appointment of the visit
     *   . Its price is the price of the appointment, minus
     *   the deposit paid for it.
     * * The deposit ({@link \WlSdk\RsPurchaseItemSid}) is the deposit of the appointment of the visit. It
     *   is listed in the same way, `k_id` is the key of the appointment.
     * * The add-ons are charged at booking and listed at their price.
     * * Nothing is due at the visit.
     *
     * The visit must belong to the client of {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultiple}, and its
     * appointment must be of the
     * service of the only item of `a_provider` of {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultiple}. A
     * service that is paid only
     * at the visit can be paid this way in a backend mode only. An item {@link \WlSdk\RsPurchaseItemSid} must be
     * the appointment of the visit, an item {@link \WlSdk\RsPurchaseItemSid} must be the service of the provider,
     * and an item {@link \WlSdk\RsPurchaseItemSid} may be any of these two.
     *
     * The flags `is_pay_later`, `is_purchase_previous` and `is_wait_list_unpaid` of the provider describe a new
     * booking. They are refused, because they would leave a part of the payment out of the total. The flag
     * `is_purchase_previous` is allowed if the provider has no purchase item.
     *
     * The current user must have the access to the client that the store requires: be this client or a relative,
     * have
     * the access to the profile, or have the privilege to sell in the store.
     *
     * {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$k_location} may be any location of
     * the business, not only the one of the visit: the
     * store takes the payment for an appointment in any of them, by the taxes of the location of the payment.
     *
     * @var string|null
     */
    public ?string $k_visit = null;

    /**
     * The gift card code.
     *
     * @var string|null
     */
    public ?string $text_coupon_code = null;

    /**
     * The discount code.
     *
     * @var string|null
     */
    public ?string $text_discount_code = null;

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

    public function params(): array
    {
        return array_filter(
            [
            'a_book_data' => $this->a_book_data,
            'a_uid' => $this->a_uid,
            'id_mode' => $this->id_mode,
            'is_walk_in' => $this->is_walk_in,
            'k_location' => $this->k_location,
            'k_visit' => $this->k_visit,
            'text_coupon_code' => $this->text_coupon_code,
            'text_discount_code' => $this->text_discount_code,
            'uid' => $this->uid,
            ],
            static fn ($v) => $v !== null
        );
    }
}
