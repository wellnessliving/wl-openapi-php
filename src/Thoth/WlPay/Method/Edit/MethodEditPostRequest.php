<?php

namespace WlSdk\Thoth\WlPay\Method\Edit;

class MethodEditPostRequest
{
    /**
     * The key of the business.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of the custom payment method to change or to delete.
     *
     * `''` in a POST request to add a new method.
     *
     * @var string|null
     */
    public ?string $k_pay_method = null;

    /**
     * The keys of the custom payment methods of the business to turn on.
     *
     * Sent together with {@link \WlSdk\Thoth\WlPay\Method\Edit\MethodEdit} by the button Save changes of the page:
     * the
     * methods of both lists get the state of their list, the other methods are not changed. Then no other field of
     * the
     * request may be sent. `null` or an empty list if no method is turned on.
     *
     * @var string[]|null
     */
    public ?array $a_pay_method_active = null;

    /**
     * The keys of the custom payment methods of the business to turn off.
     *
     * Sent together with {@link \WlSdk\Thoth\WlPay\Method\Edit\MethodEdit}: see there. `null` or an empty list if
     * no method is
     * turned off.
     *
     * @var string[]|null
     */
    public ?array $a_pay_method_inactive = null;

    /**
     * The standard payment method that a new custom method works like. One of {@link \WlSdk\RsPayMethodSid}
     * constants.
     *
     * Required for a new method. Must not be sent for an existing method or for the account balance: it can not be
     * changed.
     *
     * @var int|null
     * @see \WlSdk\RsPayMethodSid
     */
    public ?int $id_pay_method = null;

    /**
     * `true` to change the options of the payment from the account balance instead of a custom payment method.
     *
     * Then {@link \WlSdk\Thoth\WlPay\Method\Edit\MethodEdit}, {@link \WlSdk\Thoth\WlPay\Method\Edit\MethodEdit}
     * and
     * {@link \WlSdk\Thoth\WlPay\Method\Edit\MethodEdit} must not be sent.
     *
     * @var bool|null
     */
    public ?bool $is_account_balance = null;

    /**
     * Whether clients may go into a negative account balance with the method.
     *
     * Saved as `false` while clients may not pay with the method in the online store. `null` if it is not sent:
     * the
     * saved value is kept, `false` for a new method.
     *
     * @var bool|null
     */
    public ?bool $is_account_negative = null;

    /**
     * Whether clients may pay with the method in the online store.
     *
     * Always saved as `false` for a method that works like a card reader or a coupon. `null` if it is not sent:
     * the
     * saved value is kept, `false` for a new method.
     *
     * @var bool|null
     */
    public ?bool $is_client = null;

    /**
     * The name of the custom payment method.
     *
     * Required for a new method. Unique among the custom methods of the business, the letter case ignored. A new
     * or a
     * changed name is 50 characters at most; a saved longer name is accepted unchanged. `null` if it is not sent:
     * the
     * saved name is kept.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_pay_method' => $this->k_pay_method,
            'a_pay_method_active' => $this->a_pay_method_active,
            'a_pay_method_inactive' => $this->a_pay_method_inactive,
            'id_pay_method' => $this->id_pay_method,
            'is_account_balance' => $this->is_account_balance,
            'is_account_negative' => $this->is_account_negative,
            'is_client' => $this->is_client,
            'text_title' => $this->text_title,
            ],
            static fn ($v) => $v !== null
        );
    }
}
