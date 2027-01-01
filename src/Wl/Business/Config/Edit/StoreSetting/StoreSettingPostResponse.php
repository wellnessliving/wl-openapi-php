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
     * The card types that a business may accept, in the order of the Store Settings page, whether they are
     * accepted or
     * not. The accepted card types are {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$a_card_system}.
     *
     * Each element:
     *
     * @var StoreSettingPostResponseCardSystemAvailable[]|null
     */
    public ?array $a_card_system_available = null;

    /**
     * The active locations of the business itself, in the order of the business. The locations of its franchisees
     * are
     * not in this list: a business may apply a tax only to its own locations, and the page offers these.
     *
     * Read only.
     *
     * Each element:
     *
     * @var StoreSettingPostResponseLocation[]|null
     */
    public ?array $a_location = null;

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
     * The standard payment methods that the business may accept, in the order of the Store Settings page, whether
     * they
     * are accepted or not. The custom payment methods of the business are not in this list; the accepted methods
     * are
     * {@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$a_pay_method}.
     *
     * Each element:
     *
     * @var StoreSettingPostResponsePayMethodStandard[]|null
     */
    public ?array $a_pay_method_standard = null;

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
     * @var StoreSettingPostResponseTax[]|null
     */
    public ?array $a_tax = null;

    /**
     * The time zones that the batch report may be set to: the zones of the locale of the business, with the saved
     * zone
     * of the batch report, as the Store Settings page lists them (). All the zones where the locale
     * has none. Empty while the batch report is not available ({@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$is_batch_available}).
     *
     * Each element:
     *
     * Read only.
     *
     * @var StoreSettingPostResponseTimezone[]|null
     */
    public ?array $a_timezone = null;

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
     * Whether the batch report can be set for the business: `false` if the payment processor of any merchant of
     * the
     * business does not batch its transactions. The settings of the batch report are shown only while it is
     * `true`.
     *
     * @var bool|null
     */
    public ?bool $is_batch_available = null;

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
     * Whether the setting "Tax on prices" is available to the business, so the page shows it.
     *
     * @var bool|null
     */
    public ?bool $is_tax_include_available = null;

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

    /**
     * The name of the currency of the business, for example `Canadian dollars`.
     *
     * Read only: the currency follows the country of the business, set in its general information.
     *
     * @var string|null
     */
    public ?string $text_currency = null;

    /**
     * The sign of the currency of the business, for example `$`: the sign of a fixed surcharge.
     *
     * Read only, as {@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$text_currency}.
     *
     * @var string|null
     */
    public ?string $text_currency_sign = null;

    /**
     * The current date and time in the timezone of the batch report, with the abbreviation of the timezone, for
     * example
     * `Dec 10, 2026, 1:30 PM EST`: the date is in the format of the locale of the business, the time in the format
     * of
     * this page (the capital AM or PM after a space, not the `1:30pm` of the locale). Empty if the business has no
     * such
     * timezone.
     *
     * @var string|null
     */
    public ?string $text_date_current = null;

    /**
     * The URL of the page of the discount codes of the business, where the codes listed at staff checkout are
     * managed.
     *
     * Empty if the current user may not manage the discount codes.
     *
     * @var string|null
     */
    public ?string $url_discount_code = null;

    /**
     * The URL of the page of the fields of the client profile, where the fields that a guest fills in are set.
     *
     * Empty if the current user may not edit the fields of the client profile.
     *
     * @var string|null
     */
    public ?string $url_field = null;

    /**
     * The URL of the list of the products of the business, where the tracking of the usage of a product is set.
     *
     * Empty if the current user may not open the list of the products, or the business is in the bank mode.
     *
     * @var string|null
     */
    public ?string $url_product = null;

    /**
     * The URL of the list of the staff members of the business, where the commission rates of a staff member are
     * set.
     *
     * Empty if the current user may not open the list of the staff members.
     *
     * @var string|null
     */
    public ?string $url_staff = null;

    public function __construct(array $data)
    {
        $this->a_card_system = isset($data['a_card_system']) ? (array)$data['a_card_system'] : null;
        $this->a_card_system_available = isset($data['a_card_system_available']) ? array_map(static fn ($item) => new StoreSettingPostResponseCardSystemAvailable((array)$item), (array)$data['a_card_system_available']) : null;
        $this->a_location = isset($data['a_location']) ? array_map(static fn ($item) => new StoreSettingPostResponseLocation((array)$item), (array)$data['a_location']) : null;
        $this->a_pay_method = isset($data['a_pay_method']) ? (array)$data['a_pay_method'] : null;
        $this->a_pay_method_standard = isset($data['a_pay_method_standard']) ? array_map(static fn ($item) => new StoreSettingPostResponsePayMethodStandard((array)$item), (array)$data['a_pay_method_standard']) : null;
        $this->a_tax = isset($data['a_tax']) ? array_map(static fn ($item) => new StoreSettingPostResponseTax((array)$item), (array)$data['a_tax']) : null;
        $this->a_timezone = isset($data['a_timezone']) ? array_map(static fn ($item) => new StoreSettingPostResponseTimezone((array)$item), (array)$data['a_timezone']) : null;
        $this->a_tip_percent = isset($data['a_tip_percent']) ? (array)$data['a_tip_percent'] : null;
        $this->i_time_batch_report = isset($data['i_time_batch_report']) ? (int)$data['i_time_batch_report'] : null;
        $this->id_commission_type = isset($data['id_commission_type']) ? (int)$data['id_commission_type'] : null;
        $this->id_commission_type_ach = isset($data['id_commission_type_ach']) ? (int)$data['id_commission_type_ach'] : null;
        $this->id_location_default = isset($data['id_location_default']) ? (int)$data['id_location_default'] : null;
        $this->is_apply_surcharge = isset($data['is_apply_surcharge']) ? (bool)$data['is_apply_surcharge'] : null;
        $this->is_apply_surcharge_ach = isset($data['is_apply_surcharge_ach']) ? (bool)$data['is_apply_surcharge_ach'] : null;
        $this->is_auto_product_commission = isset($data['is_auto_product_commission']) ? (bool)$data['is_auto_product_commission'] : null;
        $this->is_batch_available = isset($data['is_batch_available']) ? (bool)$data['is_batch_available'] : null;
        $this->is_booking_require_card = isset($data['is_booking_require_card']) ? (bool)$data['is_booking_require_card'] : null;
        $this->is_client_remove_method = isset($data['is_client_remove_method']) ? (bool)$data['is_client_remove_method'] : null;
        $this->is_commission = isset($data['is_commission']) ? (bool)$data['is_commission'] : null;
        $this->is_custom_receipt_note = isset($data['is_custom_receipt_note']) ? (bool)$data['is_custom_receipt_note'] : null;
        $this->is_discount_code_mode_select = isset($data['is_discount_code_mode_select']) ? (bool)$data['is_discount_code_mode_select'] : null;
        $this->is_guest_purchase = isset($data['is_guest_purchase']) ? (bool)$data['is_guest_purchase'] : null;
        $this->is_location_client_select = isset($data['is_location_client_select']) ? (bool)$data['is_location_client_select'] : null;
        $this->is_location_regardless = isset($data['is_location_regardless']) ? (bool)$data['is_location_regardless'] : null;
        $this->is_location_select = isset($data['is_location_select']) ? (bool)$data['is_location_select'] : null;
        $this->is_product_track = isset($data['is_product_track']) ? (bool)$data['is_product_track'] : null;
        $this->is_register_require_card = isset($data['is_register_require_card']) ? (bool)$data['is_register_require_card'] : null;
        $this->is_save = isset($data['is_save']) ? (bool)$data['is_save'] : null;
        $this->is_save_optional = isset($data['is_save_optional']) ? (bool)$data['is_save_optional'] : null;
        $this->is_sync_batch_number = isset($data['is_sync_batch_number']) ? (bool)$data['is_sync_batch_number'] : null;
        $this->is_tax_include = isset($data['is_tax_include']) ? (bool)$data['is_tax_include'] : null;
        $this->is_tax_include_available = isset($data['is_tax_include_available']) ? (bool)$data['is_tax_include_available'] : null;
        $this->is_tax_product = isset($data['is_tax_product']) ? (bool)$data['is_tax_product'] : null;
        $this->is_tax_promotion = isset($data['is_tax_promotion']) ? (bool)$data['is_tax_promotion'] : null;
        $this->is_tax_visit = isset($data['is_tax_visit']) ? (bool)$data['is_tax_visit'] : null;
        $this->is_tip = isset($data['is_tip']) ? (bool)$data['is_tip'] : null;
        $this->is_tip_no = isset($data['is_tip_no']) ? (bool)$data['is_tip_no'] : null;
        $this->is_tip_predefine = isset($data['is_tip_predefine']) ? (bool)$data['is_tip_predefine'] : null;
        $this->is_tip_sign = isset($data['is_tip_sign']) ? (bool)$data['is_tip_sign'] : null;
        $this->k_timezone_batch_report = isset($data['k_timezone_batch_report']) ? (string)$data['k_timezone_batch_report'] : null;
        $this->m_surcharge = isset($data['m_surcharge']) ? (string)$data['m_surcharge'] : null;
        $this->m_surcharge_ach = isset($data['m_surcharge_ach']) ? (string)$data['m_surcharge_ach'] : null;
        $this->s_receipt = isset($data['s_receipt']) ? (string)$data['s_receipt'] : null;
        $this->text_currency = isset($data['text_currency']) ? (string)$data['text_currency'] : null;
        $this->text_currency_sign = isset($data['text_currency_sign']) ? (string)$data['text_currency_sign'] : null;
        $this->text_date_current = isset($data['text_date_current']) ? (string)$data['text_date_current'] : null;
        $this->url_discount_code = isset($data['url_discount_code']) ? (string)$data['url_discount_code'] : null;
        $this->url_field = isset($data['url_field']) ? (string)$data['url_field'] : null;
        $this->url_product = isset($data['url_product']) ? (string)$data['url_product'] : null;
        $this->url_staff = isset($data['url_staff']) ? (string)$data['url_staff'] : null;
    }
}
