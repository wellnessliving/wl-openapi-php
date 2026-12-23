<?php

namespace WlSdk\Wl\Pay\Processor\StripeCom;

class StripeComPayInitPostRequest
{
    /**
     * Credit card data.
     *
     * Contents of the payment source as it presents on the payment form.
     *
     * Supplied in case payment source is card.
     * `null` if payment source is other than card or payment is initialized before card data is known.
     *
     * @var array|null
     */
    public ?array $a_card = null;

    /**
     * Items of the sale for the Checkout Session. Every element:
     *
     * The total of the items must equal the payment amount, `m_amount`.
     * Empty to send one item for the whole amount. Used only if the payment runs on a Checkout Session.
     *
     * @var array[]|null
     */
    public ?array $a_line_item = null;

    /**
     * Version of the text of the mandate that the client accepted on the payment form, for a bank payment in US
     * dollars.
     *
     * The form shows the mandate of the US bank debit with a checkbox and posts the version of the text that it
     * showed,
     * only when the client checked it. A bank payment in US dollars is started only with the current version,
     * which is
     * saved in the metadata of the Payment Intent (`i_mandate_version`), and so in the log of the transaction too.
     * `null` for every other payment.
     *
     * @var int|null
     */
    public ?int $i_mandate_version = null;

    /**
     * ID of the currency.
     *
     * One of {@link \WlSdk\Core\Locale\CurrencySid} constants.
     *
     * `null` in case when not initialized yet.
     *
     * @var int|null
     * @see \WlSdk\Core\Locale\CurrencySid
     */
    public ?int $id_currency = null;

    /**
     * ID of the actor.
     *
     * One of {@link \WlSdk\RsPayActorSid} constants.
     *
     * `null` in case when not initialized yet.
     *
     * @var int|null
     * @see \WlSdk\RsPayActorSid
     */
    public ?int $id_pay_actor = null;

    /**
     * ID of pay method.
     *
     * One of {@link \WlSdk\RsPayMethodSid} constants.
     *
     * `null` in case when not initialized yet.
     *
     * @var int|null
     * @see \WlSdk\RsPayMethodSid
     */
    public ?int $id_pay_method = null;

    /**
     * Whether authorization or capture should be performed.
     *
     * `true` (or anything that is not empty) to perform authorization.
     *
     * `false` (or anything that is empty, or do not pass this value) to charge the payment amount.
     *
     * @var bool|null
     */
    public ?bool $is_authorize = null;

    /**
     * `true` if the client card form can run on a Checkout Session, `false` otherwise.
     *
     * Only the card form of the web sets it. API clients and the mobile apps do not: the mobile Payment Sheet
     * takes
     * the client secret of a Payment Intent only. A session is created only if this flag is set, the Stripe
     * Payment
     * Element is used ({@link \WlSdk\Thoth\PayProcessor\StripeCom\StripeComPayInit}) and the environment allows
     * it. The answer
     * tells which one was created:
     * `$s_checkout_session`.
     *
     * @var bool|null
     */
    public ?bool $is_checkout_session = null;

    /**
     * `true` if card swiper is used, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_pos = null;

    /**
     * `true` if the card of a payment at a card reader must be saved to the account of the client, `false`
     * otherwise
     * .
     *
     * Only a staff member can ask for it, for a client with a profile, when the client agreed. Stripe makes a card
     * for the
     * later payments then. While it is `false`, nothing is saved at Stripe. Used only together with
     * {@link \WlSdk\Thoth\PayProcessor\StripeCom\StripeComPayInit}.
     *
     * @var bool|null
     */
    public ?bool $is_save = null;

    /**
     * `true` if Stripe Payment Element form (@link https://stripe.com/docs/payments/elements) is used, `false`
     * otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_stripe_elements = null;

    /**
     * `true` if the payment is taken by Tap to Pay on the phone of the staff, `false` otherwise.
     *
     * Sent only by the Elevate Staff app, together with {@link
     * \WlSdk\Thoth\PayProcessor\StripeCom\StripeComPayInit}: Tap to Pay is a payment of
     * a card reader in which the phone is the reader. A request with this flag is refused without
     * {@link \WlSdk\Thoth\PayProcessor\StripeCom\StripeComPayInit}, and from an actor other than
     * {@link \WlSdk\RsPayActorSid}.
     *
     * @var bool|null
     */
    public ?bool $is_tap_to_pay = null;

    /**
     * Key of the business which receives the payment.
     *
     * `null` in case when not initialized yet.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the business merchant that should be used to perform the request.
     *
     * `null` in case when not initialized yet.
     *
     * @var string|null
     */
    public ?string $k_business_merchant = null;

    /**
     * Key of the saved bank account of the payer to pay with a pre-authorized debit.
     *
     * `null` if the payer enters a new bank account in the modal of Stripe. Used only if the payment method is
     * {@link \WlSdk\RsPayMethodSid}. The payer confirms the mandate in the modal of Stripe for every payment.
     * A bank payment in US dollars refuses it: a bank account in the United States is never saved.
     *
     * @var string|null
     */
    public ?string $k_pay_bank = null;

    /**
     * Key of a custom payment method.
     *
     * `null` in case when not initialized yet or empty if payment is performed with a standard payment method.
     *
     * @var string|null
     */
    public ?string $k_pay_method = null;

    /**
     * Payment amount.
     *
     * `null` in case when not initialized yet.
     *
     * @var string|null
     */
    public ?string $m_amount = null;

    /**
     * Surcharge amount.
     *
     * `null` in case when not initialized yet, empty string or null for zero surcharge amount. See
     * AbstractTransactionStartupApi::$m_amount about a subclass correcting this value (SAL-1314).
     *
     * @var string|null
     */
    public ?string $m_surcharge = null;

    /**
     * Payment method ID.
     *
     * `null` if Payment intent must be created without existing Payment method.
     *
     * @var string|null
     */
    public ?string $s_payment_method = null;

    /**
     * Payment owner user key.
     *
     * `null` in case when not initialized yet or if pay owner is anonymous.
     *
     * @var string|null
     */
    public ?string $uid_purchase = null;

    public function params(): array
    {
        return array_filter(
            [
            'a_card' => $this->a_card,
            'a_line_item' => $this->a_line_item,
            'i_mandate_version' => $this->i_mandate_version,
            'id_currency' => $this->id_currency,
            'id_pay_actor' => $this->id_pay_actor,
            'id_pay_method' => $this->id_pay_method,
            'is_authorize' => $this->is_authorize,
            'is_checkout_session' => $this->is_checkout_session,
            'is_pos' => $this->is_pos,
            'is_save' => $this->is_save,
            'is_stripe_elements' => $this->is_stripe_elements,
            'is_tap_to_pay' => $this->is_tap_to_pay,
            'k_business' => $this->k_business,
            'k_business_merchant' => $this->k_business_merchant,
            'k_pay_bank' => $this->k_pay_bank,
            'k_pay_method' => $this->k_pay_method,
            'm_amount' => $this->m_amount,
            'm_surcharge' => $this->m_surcharge,
            's_payment_method' => $this->s_payment_method,
            'uid_purchase' => $this->uid_purchase,
            ],
            static fn ($v) => $v !== null
        );
    }
}
