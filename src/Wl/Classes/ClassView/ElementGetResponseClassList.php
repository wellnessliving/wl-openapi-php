<?php

namespace WlSdk\Wl\Classes\ClassView;

class ElementGetResponseClassList
{
    /**
     * A list of class schedules. Each element has the next structure:
     *
     * @var ElementGetResponseClassListSchedule|null
     */
    public ?ElementGetResponseClassListSchedule $a_schedule = null;

    /**
     * Class-specific business policies overriding the business defaults.
     * Has the same structure as {@link \WlSdk\Wl\Business\Config\BusinessConfigGetResponse::$a_business_policy}.
     * `null` when the class uses the default business policy without overrides.
     *
     * @var ElementGetResponseClassListConfig|null
     */
    public ?ElementGetResponseClassListConfig $a_config = null;

    /**
     * The asset categories that the class needs. An empty array if the class needs none.
     * Returned only to the staff of the business in `k_business`; absent for the other users.
     * Each element has the next structure:
     *
     * @var ElementGetResponseClassListResourceType|null
     */
    public ?ElementGetResponseClassListResourceType $a_resource_type = null;

    /**
     * Keys are client type keys.
     * Values are the titles of the client types.
     * The active client types that can book the class online when `id_bookable` is
     * {@link \WlSdk\Wl\Service\BookableSid}. Empty otherwise.
     * Returned only to staff members with backend access to the business, absent for other users.
     *
     * @var array|null
     */
    public ?array $a_login_type_restriction = null;

    /**
     * The classes and events whose sessions a client can book as a make-up of this class or event.
     * Inactive and removed classes and events are listed too.
     * An empty array if make-ups are off.
     * Returned only to staff members with backend access to the business, absent for other users.
     * Each element has the next structure:
     *
     * @var ElementGetResponseClassListMakeupClass|null
     */
    public ?ElementGetResponseClassListMakeupClass $a_makeup_class = null;

    /**
     * Keys are client group keys.
     * Values are the titles of the client groups.
     * The client groups that can book the class online when `id_bookable` is {@link
     * \WlSdk\Wl\Service\BookableSid}.
     * Empty otherwise.
     * Returned only to staff members with backend access to the business, absent for other users.
     *
     * @var array|null
     */
    public ?array $a_member_group_restriction = null;

    /**
     * The custom confirmation of a booking of the class, as the notifications of the class setup show it.
     * For an event it is the confirmation of an order of tickets for a ticketed event, the confirmation of a
     * booking of a session for a non-block event, and the confirmation of a booking for a block event.
     * Returned only to staff members with backend access to the business, absent for other users.
     *
     * @var ElementGetResponseClassListNotificationConfirmation|null
     */
    public ?ElementGetResponseClassListNotificationConfirmation $a_notification_confirmation = null;

    /**
     * The custom reminder of a visit to the class, as the notifications of the class setup show it.
     * For an event it is the reminder of the event.
     * Returned only to staff members with backend access to the business, absent for other users.
     *
     * @var ElementGetResponseClassListNotificationReminder|null
     */
    public ?ElementGetResponseClassListNotificationReminder $a_notification_reminder = null;

    /**
     * Tags for quick search.
     *
     * @var ElementGetResponseClassListSearchTag|null
     */
    public ?ElementGetResponseClassListSearchTag $a_search_tag = null;

    /**
     * Information about visits that should be reviewed prior to visiting this class/event.
     *
     * @var ElementGetResponseClassListVisitsRequired|null
     */
    public ?ElementGetResponseClassListVisitsRequired $a_visits_required = null;

    /**
     * This field will be `true` if the image used for the class is an image uploaded in the class setup.
     * If an image isn't uploaded in the class setup, but there's at least one image in Setup->Locations image
     * slider,
     * this field will be `false`.
     * This field will be `null` if the class image isn't uploaded, and there are no images in location slider.
     * In such cases, an empty image is used.
     *
     * @var bool|null
     */
    public ?bool $has_own_image = null;

    /**
     * The browser-safe description.
     *
     * @var string|null
     */
    public ?string $html_description = null;

    /**
     * Special instructions safe to be inserted to a browser.
     *
     * @var string|null
     */
    public ?string $html_special_instruction = null;

    /**
     * The minimum age restriction. Deprecated and is left only for back compatibility.
     *
     * @var int|null
     */
    public ?int $i_age_from = null;

    /**
     * The minimum age restriction (months).
     *
     * @var int|null
     */
    public ?int $i_age_from_month = null;

    /**
     * The minimum age restriction (years).
     *
     * @var int|null
     */
    public ?int $i_age_from_year = null;

    /**
     * The maximum age restriction. Deprecated and is left only for back compatibility.
     *
     * @var int|null
     */
    public ?int $i_age_to = null;

    /**
     * The maximum age restriction (months).
     *
     * @var int|null
     */
    public ?int $i_age_to_month = null;

    /**
     * The maximum age restriction (years).
     *
     * @var int|null
     */
    public ?int $i_age_to_year = null;

    /**
     * The number of make-up sessions that a client may take, from `0` to `100`.
     *
     * While make-ups are on, `0` means as many make-up sessions as the client missed.
     * `0` when make-ups are off.
     * Returned only to staff members with backend access to the business, absent for other users.
     *
     * @var int|null
     */
    public ?int $i_makeup_cap = null;

    /**
     * How the class can be booked online by clients. One of {@link \WlSdk\Wl\Service\BookableSid} constants.
     * Returned only to staff members with backend access to the business, absent for other users.
     *
     * @var int|null
     * @see \WlSdk\Wl\Service\BookableSid
     */
    public ?int $id_bookable = null;

    /**
     * The purchase rule of the class or the event: how clients pay for a booking. One of {@link
     * \WlSdk\Wl\Classes\RequirePaySid}
     * constants.
     * This is the stored value. The class setup form offers the deposit only for events. When the business has no
     * merchant for its currency, the class setup form shows only the payment at the visit, whatever is stored.
     *
     * @var int|null
     * @see \WlSdk\Wl\Classes\RequirePaySid
     */
    public ?int $id_pay_require = null;

    /**
     * Determines whether age restriction exist and should be taken into account prior to booking this class/event.
     *
     * @var bool|null
     */
    public ?bool $is_age_public = null;

    /**
     * Determines whether clients can book the class or event online.
     *
     * @var bool|null
     */
    public ?bool $is_bookable = null;

    /**
     * The client notification switch of the class: `true` if it is on, `false` if it is off, and then the
     * reminders
     * of the class are not sent to clients.
     * Returned only to staff members with backend access to the business, absent for other users.
     *
     * @var bool|null
     */
    public ?bool $is_client_notification = null;

    /**
     * `true` if the deposit in `m_deposit` is a percent of the price, `false` if it is an amount of money.
     * This is the stored value, returned whatever the purchase rule in `id_pay_require` is.
     *
     * @var bool|null
     */
    public ?bool $is_deposit_percent = null;

    /**
     * `true` if make-up sessions are allowed for the class or event: it has at least one class or event in
     * `a_makeup_class`. `false` otherwise.
     * Returned only to staff members with backend access to the business, absent for other users.
     *
     * @var bool|null
     */
    public ?bool $is_makeup = null;

    /**
     * `true` - show classes only for clients who can book online.
     * `false` - show classes for all clients.
     *
     * @var bool|null
     */
    public ?bool $is_online_private = null;

    /**
     * Determines whether clients of the business can see a list of applicable Purchase Options.
     *
     * @var bool|null
     */
    public ?bool $is_promotion_client = null;

    /**
     * Determines whether the item can be booked only using promotions.
     *
     * @var bool|null
     */
    public ?bool $is_promotion_only = null;

    /**
     * Determines whether staff members of the business can see a list of applicable Purchase Options.
     *
     * @var bool|null
     */
    public ?bool $is_promotion_staff = null;

    /**
     * Determines whether the item can be paid with Drop In or not.
     * If it can be paid with Drop In, then `m_price` shows the price for one visit.
     * If this is `0`, it means the class is free.
     *
     * @var bool|null
     */
    public ?bool $is_single_buy = null;

    /**
     * Determines whether the item is virtual.
     *
     * @var bool|null
     */
    public ?bool $is_virtual = null;

    /**
     * Determines whether the item is an event or class instance.
     * If `true`, the item is an event instance.
     * Otherwise, this will be `false`.
     *
     * @var bool|null
     */
    public ?bool $is_event = null;

    /**
     * The class key.
     *
     * @var string|null
     */
    public ?string $k_class = null;

    /**
     * Promotion key of the default promotion to use when paying for the class.
     * `null` if no promotion is selected.
     *
     * @var string|null
     */
    public ?string $k_promotion_default = null;

    /**
     * The deposit that clients leave to book the class or the event: a percent of the price or an amount of money,
     * as `is_deposit_percent` says. This is the stored value; `0.00` if no deposit is stored.
     * `null` if the purchase rule in `id_pay_require` is not {@link \WlSdk\Wl\Classes\RequirePaySid}.
     *
     * @var string|null
     */
    public ?string $m_deposit = null;

    /**
     * Drop In price, if the class allows payment for one visit.
     *
     * @var string|null
     */
    public ?string $m_price = null;

    /**
     * This will be `true` if special instructions can be public.
     * Otherwise, this will be `false` if they should only be shown to the clients who booked the class.
     *
     * @var bool|null
     */
    public ?bool $show_special_instructions = null;

    /**
     * The item description.
     *
     * @var string|null
     */
    public ?string $xml_description = null;

    /**
     * The item's special instructions.
     *
     * @var string|null
     */
    public ?string $xml_special_instruction = null;

    /**
     * The URL link to the item image.
     *
     * @var string|null
     */
    public ?string $url_image = null;

    public function __construct(array $data)
    {
        $this->a_schedule = isset($data['a_schedule']) ? new ElementGetResponseClassListSchedule((array)$data['a_schedule']) : null;
        $this->a_config = isset($data['a_config']) ? new ElementGetResponseClassListConfig((array)$data['a_config']) : null;
        $this->a_resource_type = isset($data['a_resource_type']) ? new ElementGetResponseClassListResourceType((array)$data['a_resource_type']) : null;
        $this->a_login_type_restriction = isset($data['a_login_type_restriction']) ? (array)$data['a_login_type_restriction'] : null;
        $this->a_makeup_class = isset($data['a_makeup_class']) ? new ElementGetResponseClassListMakeupClass((array)$data['a_makeup_class']) : null;
        $this->a_member_group_restriction = isset($data['a_member_group_restriction']) ? (array)$data['a_member_group_restriction'] : null;
        $this->a_notification_confirmation = isset($data['a_notification_confirmation']) ? new ElementGetResponseClassListNotificationConfirmation((array)$data['a_notification_confirmation']) : null;
        $this->a_notification_reminder = isset($data['a_notification_reminder']) ? new ElementGetResponseClassListNotificationReminder((array)$data['a_notification_reminder']) : null;
        $this->a_search_tag = isset($data['a_search_tag']) ? new ElementGetResponseClassListSearchTag((array)$data['a_search_tag']) : null;
        $this->a_visits_required = isset($data['a_visits_required']) ? new ElementGetResponseClassListVisitsRequired((array)$data['a_visits_required']) : null;
        $this->has_own_image = isset($data['has_own_image']) ? (bool)$data['has_own_image'] : null;
        $this->html_description = isset($data['html_description']) ? (string)$data['html_description'] : null;
        $this->html_special_instruction = isset($data['html_special_instruction']) ? (string)$data['html_special_instruction'] : null;
        $this->i_age_from = isset($data['i_age_from']) ? (int)$data['i_age_from'] : null;
        $this->i_age_from_month = isset($data['i_age_from_month']) ? (int)$data['i_age_from_month'] : null;
        $this->i_age_from_year = isset($data['i_age_from_year']) ? (int)$data['i_age_from_year'] : null;
        $this->i_age_to = isset($data['i_age_to']) ? (int)$data['i_age_to'] : null;
        $this->i_age_to_month = isset($data['i_age_to_month']) ? (int)$data['i_age_to_month'] : null;
        $this->i_age_to_year = isset($data['i_age_to_year']) ? (int)$data['i_age_to_year'] : null;
        $this->i_makeup_cap = isset($data['i_makeup_cap']) ? (int)$data['i_makeup_cap'] : null;
        $this->id_bookable = isset($data['id_bookable']) ? (int)$data['id_bookable'] : null;
        $this->id_pay_require = isset($data['id_pay_require']) ? (int)$data['id_pay_require'] : null;
        $this->is_age_public = isset($data['is_age_public']) ? (bool)$data['is_age_public'] : null;
        $this->is_bookable = isset($data['is_bookable']) ? (bool)$data['is_bookable'] : null;
        $this->is_client_notification = isset($data['is_client_notification']) ? (bool)$data['is_client_notification'] : null;
        $this->is_deposit_percent = isset($data['is_deposit_percent']) ? (bool)$data['is_deposit_percent'] : null;
        $this->is_makeup = isset($data['is_makeup']) ? (bool)$data['is_makeup'] : null;
        $this->is_online_private = isset($data['is_online_private']) ? (bool)$data['is_online_private'] : null;
        $this->is_promotion_client = isset($data['is_promotion_client']) ? (bool)$data['is_promotion_client'] : null;
        $this->is_promotion_only = isset($data['is_promotion_only']) ? (bool)$data['is_promotion_only'] : null;
        $this->is_promotion_staff = isset($data['is_promotion_staff']) ? (bool)$data['is_promotion_staff'] : null;
        $this->is_single_buy = isset($data['is_single_buy']) ? (bool)$data['is_single_buy'] : null;
        $this->is_virtual = isset($data['is_virtual']) ? (bool)$data['is_virtual'] : null;
        $this->is_event = isset($data['is_event']) ? (bool)$data['is_event'] : null;
        $this->k_class = isset($data['k_class']) ? (string)$data['k_class'] : null;
        $this->k_promotion_default = isset($data['k_promotion_default']) ? (string)$data['k_promotion_default'] : null;
        $this->m_deposit = isset($data['m_deposit']) ? (string)$data['m_deposit'] : null;
        $this->m_price = isset($data['m_price']) ? (string)$data['m_price'] : null;
        $this->show_special_instructions = isset($data['show_special_instructions']) ? (bool)$data['show_special_instructions'] : null;
        $this->xml_description = isset($data['xml_description']) ? (string)$data['xml_description'] : null;
        $this->xml_special_instruction = isset($data['xml_special_instruction']) ? (string)$data['xml_special_instruction'] : null;
        $this->url_image = isset($data['url_image']) ? (string)$data['url_image'] : null;
    }
}
