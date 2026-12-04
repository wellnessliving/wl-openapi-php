<?php

namespace WlSdk\Wl\Business\Config\Edit\StoreSetting;

/**
 * Response from POST
 */
class StoreSettingPostResponse
{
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
     * The sales taxes of the business, each with the locations where it applies.
     *
     * In a POST request: the new list, which replaces the saved one. A tax with a key is changed, a tax without a
     * key
     * is created, and a saved tax that is not in the list is removed. The name of a tax is required and unique in
     * the
     * list; a new or a changed name is 50 characters at most, while a saved longer name is accepted unchanged. The
     * value is from `0.001` to `1000`. The tax applies either to all the locations of the business or to a list of
     * its active locations. `null` if it is not sent: the taxes are kept. An empty list can not be sent by a form,
     * so
     * all the taxes are removed by {@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSetting}.
     *
     * In the result: the saved taxes.
     *
     * Each element:
     *
     * @var StoreSettingPostResponseTax[]|null
     */
    public ?array $a_tax = null;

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
     * Whether the sales taxes apply to products by default.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value, `true` if the business has never saved it.
     *
     * @var bool|null
     */
    public ?bool $is_tax_product = null;

    /**
     * Whether the sales taxes apply to purchase options by default.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value, `false` if the business has never saved it.
     *
     * @var bool|null
     */
    public ?bool $is_tax_promotion = null;

    /**
     * Whether the sales taxes apply to services by default.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value, `false` if the business has never saved it.
     *
     * @var bool|null
     */
    public ?bool $is_tax_visit = null;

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

    /**
     * The name of the currency of the business, for example `Canadian dollars`.
     *
     * Read only: the currency follows the country of the business, set in its general information.
     *
     * @var string|null
     */
    public ?string $text_currency = null;

    public function __construct(array $data)
    {
        $this->a_card_system = isset($data['a_card_system']) ? (array)$data['a_card_system'] : null;
        $this->a_pay_method = isset($data['a_pay_method']) ? (array)$data['a_pay_method'] : null;
        $this->a_tax = isset($data['a_tax']) ? array_map(static fn ($item) => new StoreSettingPostResponseTax((array)$item), (array)$data['a_tax']) : null;
        $this->a_tip_percent = isset($data['a_tip_percent']) ? (array)$data['a_tip_percent'] : null;
        $this->id_commission_type = isset($data['id_commission_type']) ? (int)$data['id_commission_type'] : null;
        $this->id_commission_type_ach = isset($data['id_commission_type_ach']) ? (int)$data['id_commission_type_ach'] : null;
        $this->is_apply_surcharge = isset($data['is_apply_surcharge']) ? (bool)$data['is_apply_surcharge'] : null;
        $this->is_apply_surcharge_ach = isset($data['is_apply_surcharge_ach']) ? (bool)$data['is_apply_surcharge_ach'] : null;
        $this->is_tax_product = isset($data['is_tax_product']) ? (bool)$data['is_tax_product'] : null;
        $this->is_tax_promotion = isset($data['is_tax_promotion']) ? (bool)$data['is_tax_promotion'] : null;
        $this->is_tax_visit = isset($data['is_tax_visit']) ? (bool)$data['is_tax_visit'] : null;
        $this->is_tip = isset($data['is_tip']) ? (bool)$data['is_tip'] : null;
        $this->is_tip_no = isset($data['is_tip_no']) ? (bool)$data['is_tip_no'] : null;
        $this->is_tip_predefine = isset($data['is_tip_predefine']) ? (bool)$data['is_tip_predefine'] : null;
        $this->is_tip_sign = isset($data['is_tip_sign']) ? (bool)$data['is_tip_sign'] : null;
        $this->m_surcharge = isset($data['m_surcharge']) ? (string)$data['m_surcharge'] : null;
        $this->m_surcharge_ach = isset($data['m_surcharge_ach']) ? (string)$data['m_surcharge_ach'] : null;
        $this->text_currency = isset($data['text_currency']) ? (string)$data['text_currency'] : null;
    }
}
