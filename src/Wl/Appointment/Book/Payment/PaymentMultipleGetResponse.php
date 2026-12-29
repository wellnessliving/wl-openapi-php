<?php

namespace WlSdk\Wl\Appointment\Book\Payment;

/**
 * Response from GET
 */
class PaymentMultipleGetResponse
{
    /**
     * The list of amounts that the client pays at the appointments from the batch, with taxes.
     *
     * An amount is due at the appointment for an appointment whose add-ons are booked unpaid: the drop-in of a
     * service
     * that requires a card authorization only, booked online with add-ons while the business books such add-ons
     * unpaid. The client pays the service and its add-ons at the visit, so they are not in
     * {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$a_total}. No discount is applied to
     * this amount. An appointment without add-ons
     * and the balance of a deposit are not included. The service booked as an add-on of another appointment is
     * paid at
     * booking by the extra cost of the add-on, so only its add-ons are due at the appointment. When
     * {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultiple} is passed, nothing is due at the appointment: the
     * values are `0.00`.
     *
     * * Keys are provider indexes from {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultiple}.
     * * Values are the amount due at the appointment, or `0.00` if nothing is due at the appointment.
     *
     * @var string[]|null
     */
    public ?array $a_due_visit = null;

    /**
     * The list of amounts of tax that the client pays at the appointments from the batch.
     * When {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultiple} is passed, the values are `0.00`.
     *
     * * Keys are provider indexes from {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultiple}.
     * * Values are the tax in the amount of {@link
     * \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$a_due_visit}, or `0.00` if nothing is due at
     *   the appointment.
     *
     * @var string[]|null
     */
    public ?array $a_due_visit_tax = null;

    /**
     * The list of flags whether the price of the service is unknown in the amounts due at the appointments.
     *
     * * Keys are provider indexes from {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultiple}.
     * * Values are `true` if the price of the service is hidden or varies, so
     *   {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$a_due_visit} has only the add-ons,
     * and the client pays the service at the visit
     *   as well. Otherwise, `false`. When {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultiple} is passed,
     * the values are `false`.
     *
     * @var bool[]|null
     */
    public ?array $a_due_visit_unknown = null;

    /**
     * Information about the selected login promotion.
     *
     * @var PaymentMultipleGetResponsePromotionData|null
     */
    public ?PaymentMultipleGetResponsePromotionData $a_promotion_data = null;

    /**
     * List of purchase options to be purchased.
     *
     * <b>Warning:</b>
     * * This field contains incorrect data for multiple bookings. Use {@link
     * \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$a_purchase_provider} instead.
     * * This field can be safely used for a single booking.
     * * This field can contain valid data for the {@link \WlSdk\RsPurchaseItemSid} purchase that does not belong
     * to any provider.
     *
     * Array structure:
     * * Keys refer to strings in the format `id_purchase_item-k_id`.
     * * Values refer to an array with the next stricture:
     *
     * @var PaymentMultipleGetResponsePurchase|null
     */
    public ?PaymentMultipleGetResponsePurchase $a_purchase = null;

    /**
     * A list of purchase options grouped by provider.
     *
     * * The first level keys are provider indexes from {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultiple}
     * field.
     * * The second level keys are strings in the format `id_purchase_item-k_id`.
     * * Each value has the same structure as {@link
     * \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$a_purchase}.
     *
     * @var PaymentMultipleGetResponsePurchaseProvider[]|null
     */
    public ?array $a_purchase_provider = null;

    /**
     * The list of amounts to pay at booking for appointments from the batch, with taxes and without surcharges.
     *
     * * Keys are provider indexes from {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultiple}.
     * * Values are the total amount for the corresponding provider, or `0.00` if the provider has nothing to pay.
     *   The amount due at the appointment is in {@link
     * \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$a_due_visit}.
     *
     * @var string[]|null
     */
    public ?array $a_total = null;

    /**
     * `true` if the price of the service is unknown for any appointment from the batch, so
     * {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$m_due_visit} has only the add-ons of
     * that appointment, and the client pays its
     * service at the visit as well. Otherwise, `false`.
     *
     * @var bool|null
     */
    public ?bool $is_due_visit_unknown = null;

    /**
     * Location to show available appointment booking schedule.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * The gift card amount.
     *
     * @var string|null
     */
    public ?string $m_coupon = null;

    /**
     * The discount amount.
     *
     * @var string|null
     */
    public ?string $m_discount = null;

    /**
     * The amount that the client pays at the appointments from the batch, with taxes.
     *
     * It is the sum of {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$a_due_visit}. No
     * discount is applied to this amount.
     * When {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultiple} is passed, it is `0.00`.
     *
     * @var string|null
     */
    public ?string $m_due_visit = null;

    /**
     * The amount of tax that the client pays at the appointments from the batch.
     *
     * It is the sum of {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$a_due_visit_tax}.
     * When {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultiple} is passed, it is `0.00`.
     *
     * @var string|null
     */
    public ?string $m_due_visit_tax = null;

    /**
     * The discount of the whole order: the discount of the amount paid at booking.
     *
     * No discount is applied to the amount due at the appointment.
     *
     * @var string|null
     */
    public ?string $m_order_discount = null;

    /**
     * The subtotal of the whole order by the prices of the items, before discounts.
     *
     * It is the subtotal of the amount paid at booking plus the subtotal of
     * {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$m_due_visit}. In the locales where
     * the tax is included in the price, it includes
     * the tax.
     *
     * @var string|null
     */
    public ?string $m_order_subtotal = null;

    /**
     * The tax of the whole order: {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$m_tax}
     * plus {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$m_due_visit_tax}.
     *
     * @var string|null
     */
    public ?string $m_order_tax = null;

    /**
     * The total of the whole order, with taxes and without surcharges: {@link
     * \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$m_total} paid at
     * booking plus {@link \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$m_due_visit} paid at the
     * appointments.
     *
     * @var string|null
     */
    public ?string $m_order_total = null;

    /**
     * Surcharge amount calculated for credit cards (Virtual Terminal and Card Swiper).
     *
     * @var string|null
     */
    public ?string $m_surcharge = null;

    /**
     * Surcharge amount calculated for money transfers from account: ACH, Direct Entry.
     *
     * @var string|null
     */
    public ?string $m_surcharge_ach = null;

    /**
     * The amount of tax to pay at booking.
     *
     * @var string|null
     */
    public ?string $m_tax = null;

    /**
     * The amount to pay at booking, with taxes and without surcharges.
     *
     * The amount due at the appointments is in {@link
     * \WlSdk\Wl\Appointment\Book\Payment\PaymentMultipleGetResponse::$m_due_visit}.
     *
     * @var string|null
     */
    public ?string $m_total = null;

    public function __construct(array $data)
    {
        $this->a_due_visit = isset($data['a_due_visit']) ? (array)$data['a_due_visit'] : null;
        $this->a_due_visit_tax = isset($data['a_due_visit_tax']) ? (array)$data['a_due_visit_tax'] : null;
        $this->a_due_visit_unknown = isset($data['a_due_visit_unknown']) ? (array)$data['a_due_visit_unknown'] : null;
        $this->a_promotion_data = isset($data['a_promotion_data']) ? new PaymentMultipleGetResponsePromotionData((array)$data['a_promotion_data']) : null;
        $this->a_purchase = isset($data['a_purchase']) ? new PaymentMultipleGetResponsePurchase((array)$data['a_purchase']) : null;
        $this->a_purchase_provider = isset($data['a_purchase_provider']) ? array_map(static fn ($item) => new PaymentMultipleGetResponsePurchaseProvider((array)$item), (array)$data['a_purchase_provider']) : null;
        $this->a_total = isset($data['a_total']) ? (array)$data['a_total'] : null;
        $this->is_due_visit_unknown = isset($data['is_due_visit_unknown']) ? (bool)$data['is_due_visit_unknown'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->m_coupon = isset($data['m_coupon']) ? (string)$data['m_coupon'] : null;
        $this->m_discount = isset($data['m_discount']) ? (string)$data['m_discount'] : null;
        $this->m_due_visit = isset($data['m_due_visit']) ? (string)$data['m_due_visit'] : null;
        $this->m_due_visit_tax = isset($data['m_due_visit_tax']) ? (string)$data['m_due_visit_tax'] : null;
        $this->m_order_discount = isset($data['m_order_discount']) ? (string)$data['m_order_discount'] : null;
        $this->m_order_subtotal = isset($data['m_order_subtotal']) ? (string)$data['m_order_subtotal'] : null;
        $this->m_order_tax = isset($data['m_order_tax']) ? (string)$data['m_order_tax'] : null;
        $this->m_order_total = isset($data['m_order_total']) ? (string)$data['m_order_total'] : null;
        $this->m_surcharge = isset($data['m_surcharge']) ? (string)$data['m_surcharge'] : null;
        $this->m_surcharge_ach = isset($data['m_surcharge_ach']) ? (string)$data['m_surcharge_ach'] : null;
        $this->m_tax = isset($data['m_tax']) ? (string)$data['m_tax'] : null;
        $this->m_total = isset($data['m_total']) ? (string)$data['m_total'] : null;
    }
}
