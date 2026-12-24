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
     * one that a business may accept: {@link \WlSdk\ACardSystemSid}, {@link \WlSdk\ACardSystemSid},
     * {@link \WlSdk\ACardSystemSid} or {@link \WlSdk\ACardSystemSid}. `null` if it is not sent: the
     * list is kept.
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
     * Together with {@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSetting} the list holds only the taxes
     * to create or to change, and
     * the saved taxes that are not in it are kept; the taxes to remove are in {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSetting}. A
     * saved tax of such a list may be sent as its key and the fields that have changed: the fields that are not
     * sent keep
     * their saved values, with the groups `f_value` with `id_tax` and `a_location` with `is_location_all` taken as
     * one
     * field (a group of which one field is sent has the other as sent, empty if not). The names of the taxes of
     * the list
     * are compared with the names of the saved taxes that stay, and those taxes are not validated otherwise.
     *
     * In the result: the saved taxes.
     *
     * Each element:
     *
     * @var array[]|null
     */
    public ?array $a_tax = null;

    /**
     * The keys of the sales taxes to remove, when the taxes are sent as changes.
     *
     * In a POST request: the saved taxes to remove, the other saved taxes are kept. It is sent only together with
     * {@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSetting}. A tax of this list must be a saved tax of
     * the business, and may not be
     * in {@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$a_tax} too. An empty list
     * can not be sent by a form, and `null` removes nothing.
     *
     * Not in the result: the saved taxes are in {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$a_tax}.
     *
     * @var string[]|null
     */
    public ?array $a_tax_remove = null;

    /**
     * The preset tip percentages that are offered at checkout, for example `15.00`.
     *
     * In a POST request: the new list, which replaces the saved one while preset tips are on
     * ({@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$is_tip_predefine}). Each
     * percentage is a number from `0.01` to `100.00`, with at most
     * 2 decimal places; a percentage repeated in the list is saved once. While preset tips are off, the sent list
     * is
     * ignored. `null` if it is not sent: the list is kept. An empty list can not be sent by a form, so the list is
     * cleared by {@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSetting}, or by turning the preset
     * percentages off
     * ({@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$is_tip_predefine} `false`).
     *
     * In the result: the saved list.
     *
     * @var string[]|null
     */
    public ?array $a_tip_percent = null;

    /**
     * The cut-off time of the batch report: the time of the day, in seconds from midnight, after which the sales
     * go into
     * the report of the next day. It is counted in the timezone {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$k_timezone_batch_report}.
     *
     * In a POST request: the new value, sent together with {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$k_timezone_batch_report}, never
     * alone. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved time; while the business has saved no time and no timezone, the one that the
     * payment
     * processor of the business gives. `0` if there is none.
     *
     * @var int|null
     */
    public ?int $i_time_batch_report = null;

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
     * The location that is selected by default for a staff member at checkout. One of {@link
     * \WlSdk\Wl\Business\Config\LocationDefaultSid}
     * constants.
     *
     * In a POST request: the new location. It is saved only while staff members must select a location at checkout
     * ({@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$is_location_select}), and is
     * ignored otherwise. `null` if it is not sent: the saved
     * location is kept, and no location is selected by default when staff members start to select one.
     *
     * In the result: the saved location. `null` while staff members do not select a location at checkout.
     *
     * @var int|null
     * @see \WlSdk\Wl\Business\Config\LocationDefaultSid
     */
    public ?int $id_location_default = null;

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
     * Whether the commissions of the staff members chosen in the settings of a product or a purchase option apply
     * automatically when that item is sold.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value, `false` if the business has never saved it.
     *
     * @var bool|null
     */
    public ?bool $is_auto_product_commission = null;

    /**
     * Whether clients must add a credit card to their profile to book services online.
     *
     * In a POST request: the new value. It is saved as `true` while clients must add a credit card to register
     * ({@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$is_register_require_card}),
     * whatever is sent. `null` if it is not sent: the value is
     * kept, and it is turned on when the rule of the registration is turned on.
     *
     * In the result: the saved value, `false` if the business has never saved it.
     *
     * @var bool|null
     */
    public ?bool $is_booking_require_card = null;

    /**
     * Whether clients may remove their saved payment methods from their profile.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value, `false` if the business has never saved it.
     *
     * @var bool|null
     */
    public ?bool $is_client_remove_method = null;

    /**
     * Whether staff members may apply commissions manually at checkout.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value, `false` if the business has never saved it.
     *
     * @var bool|null
     */
    public ?bool $is_commission = null;

    /**
     * Whether staff members may add a custom note to the receipt of a client at checkout.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value, `false` if the business has never saved it.
     *
     * @var bool|null
     */
    public ?bool $is_custom_receipt_note = null;

    /**
     * Whether staff members choose a discount code from a list of the discount codes of the business at checkout,
     * instead of typing it.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value, `false` if the business has never saved it.
     *
     * @var bool|null
     */
    public ?bool $is_discount_code_mode_select = null;

    /**
     * Whether clients may buy in the online store as a guest, without signing in or creating an account.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value, `false` if the business has never saved it.
     *
     * @var bool|null
     */
    public ?bool $is_guest_purchase = null;

    /**
     * Whether clients must select a location at checkout in the online store.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_location_client_select = null;

    /**
     * Whether the online store shows the purchase options of all the locations, not only of the location that the
     * client chose.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_location_regardless = null;

    /**
     * Whether staff members must select a location at checkout.
     *
     * In a POST request: the new value. While it is off, the location selected by default
     * ({@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$id_location_default}) is not
     * kept. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_location_select = null;

    /**
     * `true` to save the empty list of the standard payment methods, which returns the business to the default
     * payment
     * methods.
     *
     * The same as an empty list of {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$a_pay_method}, which a form can not
     * send. Must not be sent
     * together with a list of the payment methods that is not empty. `false` or `null` if it is not sent: the list
     * is
     * saved by {@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$a_pay_method}.
     *
     * @var bool|null
     */
    public ?bool $is_pay_method_clear = null;

    /**
     * Whether the products of the business can be set to track their usage: the products that clients buy are kept
     * in
     * their profiles and counted down at every use, such as prepaid add-ons of a service.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value, `false` if the business has never saved it.
     *
     * @var bool|null
     */
    public ?bool $is_product_track = null;

    /**
     * Whether clients must add a credit card to their profile to register.
     *
     * In a POST request: the new value. While it is on, clients must add a credit card to book services too
     * ({@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$is_booking_require_card}).
     * `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value, `false` if the business has never saved it.
     *
     * @var bool|null
     */
    public ?bool $is_register_require_card = null;

    /**
     * Whether a new credit card or bank account of a client is saved to the profile of the client by default: the
     * initial state of the choice to save it in the payment form.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value, `false` if the business has never saved it.
     *
     * @var bool|null
     */
    public ?bool $is_save = null;

    /**
     * Whether clients choose whether their credit card or bank account is saved when they pay online. While it is
     * off,
     * the payment method is always saved.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value, `false` if the business has never saved it.
     *
     * @var bool|null
     */
    public ?bool $is_save_optional = null;

    /**
     * Whether the batch numbers of the payment processor are used in the All Sales Report and the Batch
     * Reconciliation
     * Report instead of the batch numbers of WellnessLiving.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value, `false` if the business has never saved it.
     *
     * @var bool|null
     */
    public ?bool $is_sync_batch_number = null;

    /**
     * `true` if the sales taxes are sent as changes and not as the whole list.
     *
     * In a POST request: {@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$a_tax} holds
     * only the taxes to create or to change, and
     * {@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSetting} the taxes to remove; every other saved tax
     * is kept, so a tax that another
     * user has added since the page was loaded is not removed. It can not be sent together with
     * {@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSetting}. `false` or `null` if it is not sent:
     * {@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$a_tax} is the
     * whole list.
     *
     * @var bool|null
     */
    public ?bool $is_tax_change = null;

    /**
     * `true` to remove all the sales taxes of the business.
     *
     * The same as an empty list of {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$a_tax}, which a form can not send.
     * Must not be sent
     * together with a list of the taxes that is not empty. `false` or `null` if it is not sent: the taxes are
     * saved by
     * {@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$a_tax}.
     *
     * @var bool|null
     */
    public ?bool $is_tax_clear = null;

    /**
     * Whether the prices of the business include tax, the setting "Tax on prices" (WL-91296).
     *
     * In a POST request: the card the staff member picked, `true` for "Tax is included in prices", `false` for
     * "Tax is added at
     * checkout". It is saved only where it differs from the mode of the business and the setting is available
     * ({@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$is_tax_include_available}), so
     * a save that leaves the card as shown keeps the business
     * on the locale of its country. `null` if it is not sent: the value is kept.
     *
     * In the result: whether the prices of the business include tax now: its saved value, or the mode of the
     * locale of its
     * country where it has never saved one or the setting is not available.
     *
     * @var bool|null
     */
    public ?bool $is_tax_include = null;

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
     * `true` to remove all the preset tip percentages of the business, while the preset percentages stay on.
     *
     * The same as an empty list of {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$a_tip_percent}, which a form can not
     * send. Must not be sent
     * together with a list of the percentages that is not empty. `false` or `null` if it is not sent: the list is
     * saved
     * by {@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$a_tip_percent}.
     *
     * @var bool|null
     */
    public ?bool $is_tip_clear = null;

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
     * In a POST request: the new value. When `false` is sent, the list of the preset tip percentages is cleared.
     * It is
     * saved as `false` while tips are off ({@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$is_tip}), and the list is then kept.
     * `null` if it
     * is not sent: the value is kept.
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
     * The key of the timezone in which the cut-off time of the batch report is counted.
     *
     * In a POST request: the new value, sent together with {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$i_time_batch_report}, never alone.
     * `null` if it is not sent: the value is kept.
     *
     * In the result: the saved timezone; while the business has saved no time and no timezone, the one that the
     * payment
     * processor of the business or the timezone of the business gives. Empty if there is none.
     *
     * @var string|null
     */
    public ?string $k_timezone_batch_report = null;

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
     * The text that is shown at the bottom of every receipt of a client, in the current language.
     *
     * In a POST request: the new text, at most 2000 characters. `null` if it is not sent: the text is kept. An
     * empty
     * text is saved as it is.
     *
     * In the result: the saved text; the default one ("Thanks for visiting" and the title of the business) while
     * the
     * saved text is empty.
     *
     * @var string|null
     */
    public ?string $s_receipt = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'a_card_system' => $this->a_card_system,
            'a_pay_method' => $this->a_pay_method,
            'a_tax' => $this->a_tax,
            'a_tax_remove' => $this->a_tax_remove,
            'a_tip_percent' => $this->a_tip_percent,
            'i_time_batch_report' => $this->i_time_batch_report,
            'id_commission_type' => $this->id_commission_type,
            'id_commission_type_ach' => $this->id_commission_type_ach,
            'id_location_default' => $this->id_location_default,
            'is_apply_surcharge' => $this->is_apply_surcharge,
            'is_apply_surcharge_ach' => $this->is_apply_surcharge_ach,
            'is_auto_product_commission' => $this->is_auto_product_commission,
            'is_booking_require_card' => $this->is_booking_require_card,
            'is_client_remove_method' => $this->is_client_remove_method,
            'is_commission' => $this->is_commission,
            'is_custom_receipt_note' => $this->is_custom_receipt_note,
            'is_discount_code_mode_select' => $this->is_discount_code_mode_select,
            'is_guest_purchase' => $this->is_guest_purchase,
            'is_location_client_select' => $this->is_location_client_select,
            'is_location_regardless' => $this->is_location_regardless,
            'is_location_select' => $this->is_location_select,
            'is_pay_method_clear' => $this->is_pay_method_clear,
            'is_product_track' => $this->is_product_track,
            'is_register_require_card' => $this->is_register_require_card,
            'is_save' => $this->is_save,
            'is_save_optional' => $this->is_save_optional,
            'is_sync_batch_number' => $this->is_sync_batch_number,
            'is_tax_change' => $this->is_tax_change,
            'is_tax_clear' => $this->is_tax_clear,
            'is_tax_include' => $this->is_tax_include,
            'is_tax_product' => $this->is_tax_product,
            'is_tax_promotion' => $this->is_tax_promotion,
            'is_tax_visit' => $this->is_tax_visit,
            'is_tip' => $this->is_tip,
            'is_tip_clear' => $this->is_tip_clear,
            'is_tip_no' => $this->is_tip_no,
            'is_tip_predefine' => $this->is_tip_predefine,
            'is_tip_sign' => $this->is_tip_sign,
            'k_timezone_batch_report' => $this->k_timezone_batch_report,
            'm_surcharge' => $this->m_surcharge,
            'm_surcharge_ach' => $this->m_surcharge_ach,
            's_receipt' => $this->s_receipt,
            ],
            static fn ($v) => $v !== null
        );
    }
}
