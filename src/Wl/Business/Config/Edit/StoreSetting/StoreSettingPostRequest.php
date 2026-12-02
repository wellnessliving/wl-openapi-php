<?php

namespace WlSdk\Wl\Business\Config\Edit\StoreSetting;

class StoreSettingPostRequest
{
    /**
     * Key of the business.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The card types that the business accepts. Each is one of {@link \WlSdk\ACardSystemSid} constants.
     *
     * In a POST request: the new list, which replaces the saved one. It may not be empty, and each card type must
     * be
     * one that a business may accept. `null` if it is not sent: the list is kept.
     *
     * In the result: the saved list.
     *
     * @var int[]|null
     */
    public ?array $a_card_system = null;

    /**
     * The standard payment methods that the business accepts. Each is one of {@link \WlSdk\RsPayMethodSid}
     * constants. The
     * custom payment methods of the business are not in this list.
     *
     * In a POST request: the new list, which replaces the saved one. A list with the payment from the account
     * balance
     * ({@link \WlSdk\RsPayMethodSid}) alone is refused. An empty list returns the business to the default payment
     * methods. `null` if it is not sent: the list is kept.
     *
     * In the result: the saved list, or the default payment methods if the business has not chosen any.
     *
     * @var int[]|null
     */
    public ?array $a_pay_method = null;

    /**
     * The preset tip percentages that are offered at checkout, for example `15.00`.
     *
     * In a POST request: the new list, which replaces the saved one while preset tips are on
     * ({@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$is_tip_predefine}). Each
     * percentage is a number above `0` and at most `1000000.00`,
     * with at most 2 decimal places; a percentage repeated in the list is saved once. While preset tips are off,
     * the
     * list is cleared and the sent one is ignored. `null` if it is not sent: the list is kept.
     *
     * In the result: the saved list.
     *
     * @var string[]|null
     */
    public ?array $a_tip_percent = null;

    /**
     * The type of the surcharge of credit card payments: a fixed amount or a percent of the payment. One of
     * {@link \WlSdk\RsCommissionTypeSid} constants.
     *
     * In a POST request: the new type. It must be sent together with {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$m_surcharge}. `null` if
     * it is not sent: the type is kept.
     *
     * In the result: the saved type.
     *
     * @var int|null
     * @see \WlSdk\RsCommissionTypeSid
     */
    public ?int $id_commission_type = null;

    /**
     * The type of the surcharge of ACH payments: a fixed amount or a percent of the payment. One of
     * {@link \WlSdk\RsCommissionTypeSid} constants.
     *
     * In a POST request: the new type. It must be sent together with {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$m_surcharge_ach}. `null`
     * if it is not sent: the type is kept.
     *
     * In the result: the saved type.
     *
     * @var int|null
     * @see \WlSdk\RsCommissionTypeSid
     */
    public ?int $id_commission_type_ach = null;

    /**
     * Whether a surcharge is added to credit card payments.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_apply_surcharge = null;

    /**
     * Whether a surcharge is added to ACH payments.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_apply_surcharge_ach = null;

    /**
     * Whether the business accepts tips at checkout.
     *
     * In a POST request: the new value. While tips are off, {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$is_tip_no},
     * {@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$is_tip_predefine} and {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$is_tip_sign} are saved as `false`.
     * `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_tip = null;

    /**
     * Whether the "No tip" option is offered at checkout.
     *
     * In a POST request: the new value. It is saved as `false` while tips are off ({@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$is_tip}).
     * `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_tip_no = null;

    /**
     * Whether the preset tip percentages ({@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$a_tip_percent}) are offered at
     * checkout.
     *
     * In a POST request: the new value. When it is `false`, the list of the preset tip percentages is cleared. It
     * is
     * saved as `false` while tips are off ({@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$is_tip}). `null` if it is not sent:
     * the value is
     * kept.
     *
     * In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_tip_predefine = null;

    /**
     * Whether the client must sign after selecting a tip.
     *
     * In a POST request: the new value. It is saved as `false` while tips are off ({@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$is_tip}).
     * `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_tip_sign = null;

    /**
     * The surcharge of credit card payments: the amount for the type {@link \WlSdk\RsCommissionTypeSid}, or the
     * percent for the type {@link \WlSdk\RsCommissionTypeSid}, for example `2.50`.
     *
     * In a POST request: the new amount or percent, a number of `0` or more with at most 2 decimal places; a
     * percent
     * may not be over `100.00`. Sent without {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$id_commission_type}, it is taken by
     * the saved
     * type. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value.
     *
     * @var string|null
     */
    public ?string $m_surcharge = null;

    /**
     * The surcharge of ACH payments: the amount for the type {@link \WlSdk\RsCommissionTypeSid}, or the percent
     * for
     * the type {@link \WlSdk\RsCommissionTypeSid}, for example `2.50`.
     *
     * In a POST request: the new amount or percent, a number of `0` or more with at most 2 decimal places; a
     * percent
     * may not be over `100.00`. Sent without {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$id_commission_type_ach}, it is taken
     * by the
     * saved type. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value.
     *
     * @var string|null
     */
    public ?string $m_surcharge_ach = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'a_card_system' => $this->a_card_system,
            'a_pay_method' => $this->a_pay_method,
            'a_tip_percent' => $this->a_tip_percent,
            'id_commission_type' => $this->id_commission_type,
            'id_commission_type_ach' => $this->id_commission_type_ach,
            'is_apply_surcharge' => $this->is_apply_surcharge,
            'is_apply_surcharge_ach' => $this->is_apply_surcharge_ach,
            'is_tip' => $this->is_tip,
            'is_tip_no' => $this->is_tip_no,
            'is_tip_predefine' => $this->is_tip_predefine,
            'is_tip_sign' => $this->is_tip_sign,
            'm_surcharge' => $this->m_surcharge,
            'm_surcharge_ach' => $this->m_surcharge_ach,
            ],
            static fn ($v) => $v !== null
        );
    }
}
