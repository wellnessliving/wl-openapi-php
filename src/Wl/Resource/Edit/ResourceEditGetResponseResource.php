<?php

namespace WlSdk\Wl\Resource\Edit;

class ResourceEditGetResponseResource
{
    /**
     * Keys of the Book Now tabs of the assets in which the asset is shown. `'0'` is the default tab of the assets
     * of the business.
     *
     * @var string[]|null
     */
    public ?array $a_class_tab = null;

    /**
     * Booking windows of the member groups, while `is_member_group_book_window` is set. The keys are the keys of
     * the member groups ; each value:
     *
     * @var ResourceEditGetResponseResourceMemberGroupBookWindow|null
     */
    public ?ResourceEditGetResponseResourceMemberGroupBookWindow $a_member_group_book_window = null;

    /**
     * Booking durations and their prices. The keys are the durations in minutes; each value:
     *
     * @var ResourceEditGetResponseResourcePeriod|null
     */
    public ?ResourceEditGetResponseResourcePeriod $a_period = null;

    /**
     * Keys of the search tags of the asset.
     *
     * @var string[]|null
     */
    public ?array $a_search_tag = null;

    /**
     * Keys of the QUICK buy products of the asset, while `is_quick_buy` is set.
     *
     * @var string[]|null
     */
    public ?array $a_shop_product = null;

    /**
     * Revenue categories of the asset, while the booking is on. The keys are the keys of the categories
     * ; each value:
     *
     * @var ResourceEditGetResponseResourceTag|null
     */
    public ?ResourceEditGetResponseResourceTag $a_tag = null;

    /**
     * Keys of the taxes of the booking, while `is_tax_enable` is set.
     *
     * @var string[]|null
     */
    public ?array $a_tax = null;

    /**
     * Deposit of the booking, while `id_service_require` is {@link \WlSdk\RsServiceRequireSid}. A percent of
     * the price while `is_deposit_percent` is set, an amount otherwise.
     *
     * @var string|null
     */
    public ?string $f_deposit = null;

    /**
     * `true` if the asset is hidden in the mobile application, `false` otherwise. Changed by an administrator
     * only.
     *
     * @var bool|null
     */
    public ?bool $hide_application = null;

    /**
     * Months of the minimum age of a client. `null` if not set.
     *
     * @var int|null
     */
    public ?int $i_age_from_month = null;

    /**
     * Years of the minimum age of a client. `null` if not set.
     *
     * @var int|null
     */
    public ?int $i_age_from_year = null;

    /**
     * Months of the maximum age of a client. `null` if not set.
     *
     * @var int|null
     */
    public ?int $i_age_to_month = null;

    /**
     * Years of the maximum age of a client. `null` if not set.
     *
     * @var int|null
     */
    public ?int $i_age_to_year = null;

    /**
     * Rotation of the shape in degrees, from 0 to 359, while `id_image` is {@link
     * \WlSdk\Wl\Resource\Image\ImageSid}.
     *
     * @var int|null
     */
    public ?int $i_angle = null;

    /**
     * Clients must book at least this time before the start of a session.
     *
     * @var int|null
     */
    public ?int $i_book_before = null;

    /**
     * Clients may book at most this time before the start of a session.
     *
     * @var int|null
     */
    public ?int $i_book_future = null;

    /**
     * Minutes after the start of a session in which a client may check in.
     *
     * @var int|null
     */
    public ?int $i_book_open = null;

    /**
     * Look ahead window of the staff.
     *
     * @var int|null
     */
    public ?int $i_book_quick = null;

    /**
     * Look ahead window of the clients.
     *
     * @var int|null
     */
    public ?int $i_book_quick_app = null;

    /**
     * Clients must cancel at least this time before a session to avoid a penalty.
     *
     * @var int|null
     */
    public ?int $i_cancel = null;

    /**
     * Time after a booking in which a client may cancel it without a penalty.
     *
     * @var int|null
     */
    public ?int $i_grace_period = null;

    /**
     * Booking interval in minutes. `0` for the custom interval of `i_interval_hour` and `i_interval_minute`.
     *
     * @var int|null
     */
    public ?int $i_interval = null;

    /**
     * Hours of the custom booking interval.
     *
     * @var int|null
     */
    public ?int $i_interval_hour = null;

    /**
     * Minutes of the custom booking interval.
     *
     * @var int|null
     */
    public ?int $i_interval_minute = null;

    /**
     * Hours of the time the asset is blocked after each booking, while `is_padding` is set.
     *
     * @var int|null
     */
    public ?int $i_padding_after_hour = null;

    /**
     * Minutes of the time the asset is blocked after each booking, while `is_padding` is set.
     *
     * @var int|null
     */
    public ?int $i_padding_after_minute = null;

    /**
     * Hours of the time the asset is blocked before each booking, while `is_padding` is set.
     *
     * @var int|null
     */
    public ?int $i_padding_before_hour = null;

    /**
     * Minutes of the time the asset is blocked before each booking, while `is_padding` is set.
     *
     * @var int|null
     */
    public ?int $i_padding_before_minute = null;

    /**
     * Time before a session when a client is moved from the wait list to the active list.
     *
     * @var int|null
     */
    public ?int $i_promote = null;

    /**
     * Time before a session in which the clients of the wait list are notified.
     *
     * @var int|null
     */
    public ?int $i_promote_fastest_response = null;

    /**
     * Time in which a client must confirm the move from the wait list to the active list.
     *
     * @var int|null
     */
    public ?int $i_promote_require_confirm = null;

    /**
     * Count of the units of the asset, from 1 to 1024.
     *
     * @var int|null
     */
    public ?int $i_quantity = null;

    /**
     * Minutes before a virtual session when it starts automatically.
     *
     * @var int|null
     */
    public ?int $i_service_virtual_auto_start = null;

    /**
     * Count of the visits of a purchase option that a booking takes, while `is_visit_multiple` is set.
     *
     * @var int|null
     */
    public ?int $i_visit = null;

    /**
     * The maximum count of the clients in the wait list, while `is_wait_list_limit` is set.
     *
     * @var int|null
     */
    public ?int $i_wait_list_limit = null;

    /**
     * Kind of the age restriction. One of {@link \WlSdk\Wl\Service\AgeRestrictionStatusSid} constants. `null` if
     * not set.
     *
     * @var int|null
     * @see \WlSdk\Wl\Service\AgeRestrictionStatusSid
     */
    public ?int $id_age_restrict = null;

    /**
     * Unit of `i_book_before`. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_book_before = null;

    /**
     * Unit of `i_book_future`. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_book_future = null;

    /**
     * Unit of `i_book_quick`. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_book_quick = null;

    /**
     * Unit of `i_book_quick_app`. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_book_quick_app = null;

    /**
     * Unit of `i_cancel`. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_cancel = null;

    /**
     * Unit of `i_grace_period`. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_grace_period = null;

    /**
     * Kind of the image of the asset. One of {@link \WlSdk\Wl\Resource\Image\ImageSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Resource\Image\ImageSid
     */
    public ?int $id_image = null;

    /**
     * Icon of the asset, while `id_image` is {@link \WlSdk\Wl\Resource\Image\ImageSid}. One of {@link
     * \WlSdk\Wl\Resource\Image\ImageIconSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Resource\Image\ImageIconSid
     */
    public ?int $id_image_icon = null;

    /**
     * Shape of the asset, while `id_image` is {@link \WlSdk\Wl\Resource\Image\ImageSid}. One of {@link
     * \WlSdk\Wl\Resource\Image\ImageShapeSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Resource\Image\ImageShapeSid
     */
    public ?int $id_image_shape = null;

    /**
     * Kind of the notes of the visits. One of {@link \WlSdk\Wl\Visit\Note\Sid\NoteSid} constants. `0` if not set.
     *
     * @var int|null
     * @see \WlSdk\Wl\Visit\Note\Sid\NoteSid
     */
    public ?int $id_note = null;

    /**
     * Unit of `i_promote`. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_promote = null;

    /**
     * Unit of `i_promote_fastest_response`. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_promote_fastest_response = null;

    /**
     * Unit of `i_promote_require_confirm`. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_promote_require_confirm = null;

    /**
     * Which purchase options are offered. One of {@link \WlSdk\Wl\Service\Edit\PromotionAvailableModeSid}
     * constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Service\Edit\PromotionAvailableModeSid
     */
    public ?int $id_promotion_mode = null;

    /**
     * What a client must pay to book. One of {@link \WlSdk\RsServiceRequireSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsServiceRequireSid
     */
    public ?int $id_service_require = null;

    /**
     * Status given to a booking by default. One of {@link \WlSdk\RsVisitActionSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsVisitActionSid
     */
    public ?int $id_visit_action = null;

    /**
     * How the clients of the wait list are promoted. One of {@link
     * \WlSdk\Wl\Business\Policy\BusinessPolicyWaitListPromotionEnum} cases.
     *
     * @var int|null
     * @see \WlSdk\Wl\Business\Policy\BusinessPolicyWaitListPromotionEnum
     */
    public ?int $id_wait_list_promotion = null;

    /**
     * `true` if the asset is active, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * `true` if the age restriction is shown to the clients, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_age_public = null;

    /**
     * `true` if the age restriction is on, `false` otherwise. `null` for a new asset.
     *
     * @var bool|null
     */
    public ?bool $is_age_restrict = null;

    /**
     * `true` to apply the cancellation policy to the bookings that exist already, `false` otherwise. Not saved:
     * `get()` returns `false`.
     *
     * @var bool|null
     */
    public ?bool $is_apply_already_scheduled = null;

    /**
     * `true` if the clients are checked in automatically, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_attend_auto = null;

    /**
     * `true` if an unpaid client may check in, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_attend_free = null;

    /**
     * `true` if the clients may check in themselves, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_attend_self = null;

    /**
     * `true` if the clients may check in through the attendance web application, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_attend_self_reception = null;

    /**
     * `true` if a client promoted from the wait list is charged automatically, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_auto_charge_promotion = null;

    /**
     * `true` to make the birthday of a client required while the age restriction is on, `false` otherwise. Not
     * saved: `get()` returns `false`.
     *
     * @var bool|null
     */
    public ?bool $is_birthday_update_require = null;

    /**
     * `true` if the asset may be booked apart from the services, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_book = null;

    /**
     * `true` if the clients may book the asset themselves, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_book_client = null;

    /**
     * `true` if the clients may book the asset for a guest, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_book_for_guest = null;

    /**
     * `true` if a client may check in to a session in progress, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_book_open = null;

    /**
     * `true` if the clients get the reminders of their bookings, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_client_notification = null;

    /**
     * `true` if the asset has booking policies of its own, `false` if it takes those of the business.
     *
     * @var bool|null
     */
    public ?bool $is_config = null;

    /**
     * `true` if `f_deposit` is a percent of the price, `false` if it is an amount.
     *
     * @var bool|null
     */
    public ?bool $is_deposit_percent = null;

    /**
     * `true` if the clients may cancel their bookings, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_enable_client_cancel = null;

    /**
     * `true` if `i_grace_period` is on, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_enable_grace_period = null;

    /**
     * `true` if `a_member_group_book_window` is on, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_member_group_book_window = null;

    /**
     * `true` if the asset is blocked before and after each booking, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_padding = null;

    /**
     * `true` if a client with a negative balance may not book, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_prevent_booking = null;

    /**
     * `true` if a client promoted from the wait list after the late cancellation period started gets no penalty,
     * `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_promote_waive_penalty = null;

    /**
     * `true` if the asset offers QUICK buy products, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_quick_buy = null;

    /**
     * `true` if the unpaid visits are reconciled at the check-in, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_reconcile_auto = null;

    /**
     * `true` if a requested booking is paid after the staff approves it, `false` if before.
     *
     * @var bool|null
     */
    public ?bool $is_request_free = null;

    /**
     * `true` if a client selects the unit of the asset on the layout, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_select = null;

    /**
     * `true` if the clients may check in through the self check-in kiosk, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_self_reception = null;

    /**
     * `true` if a virtual session starts automatically, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_service_virtual_auto_start = null;

    /**
     * `true` if a single session may be bought, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_single_buy = null;

    /**
     * `true` if a single session is the default purchase option, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_single_default = null;

    /**
     * `true` if the staff must approve a booking, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_staff_confirm = null;

    /**
     * `true` if the staff get the reminders of the bookings, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_staff_notification = null;

    /**
     * `true` if `a_tax` is on, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_tax_enable = null;

    /**
     * `true` if a booking takes `i_visit` visits of a purchase option, `false` if one visit.
     *
     * @var bool|null
     */
    public ?bool $is_visit_multiple = null;

    /**
     * `true` if the wait list is on, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_wait = null;

    /**
     * `true` if `i_wait_list_limit` is on, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_wait_list_limit = null;

    /**
     * `true` if a client of the wait list does not pay, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_wait_list_unpaid = null;

    /**
     * City of an off-site venue. `'0'` if not set.
     *
     * @var string|null
     */
    public ?string $k_city = null;

    /**
     * Key of the Book Now tab of the asset, while the booking is on. `null` if not set.
     *
     * @var string|null
     */
    public ?string $k_class_tab = null;

    /**
     * Key of the location of the asset. The only location of the business when it has one.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * Key of the default purchase option. `null` if not set.
     *
     * @var string|null
     */
    public ?string $k_promotion_default = null;

    /**
     * Colors of the background and of the border in the calendar, separated by a space.
     *
     * @var string|null
     */
    public ?string $s_color = null;

    /**
     * Color of the background in the calendar, used when `s_color` is empty. Not saved:
     * `get()` returns an empty string.
     *
     * @var string|null
     */
    public ?string $s_color_custom = null;

    /**
     * Description of the asset.
     *
     * @var string|null
     */
    public ?string $s_description = null;

    /**
     * Prompt of the selection of a unit, while `is_select` is set. 256 characters at most.
     *
     * @var string|null
     */
    public ?string $s_select_prompt = null;

    /**
     * Title of the asset. From 1 to 256 characters.
     *
     * @var string|null
     */
    public ?string $s_title = null;

    /**
     * Address of an off-site venue. 1024 characters at most.
     *
     * @var string|null
     */
    public ?string $text_address = null;

    /**
     * Second line of the address of an off-site venue. 1024 characters at most.
     *
     * @var string|null
     */
    public ?string $text_guide = null;

    /**
     * Postal code of an off-site venue. 32 characters at most.
     *
     * @var string|null
     */
    public ?string $text_postal = null;

    public function __construct(array $data)
    {
        $this->a_class_tab = isset($data['a_class_tab']) ? (array)$data['a_class_tab'] : null;
        $this->a_member_group_book_window = isset($data['a_member_group_book_window']) ? new ResourceEditGetResponseResourceMemberGroupBookWindow((array)$data['a_member_group_book_window']) : null;
        $this->a_period = isset($data['a_period']) ? new ResourceEditGetResponseResourcePeriod((array)$data['a_period']) : null;
        $this->a_search_tag = isset($data['a_search_tag']) ? (array)$data['a_search_tag'] : null;
        $this->a_shop_product = isset($data['a_shop_product']) ? (array)$data['a_shop_product'] : null;
        $this->a_tag = isset($data['a_tag']) ? new ResourceEditGetResponseResourceTag((array)$data['a_tag']) : null;
        $this->a_tax = isset($data['a_tax']) ? (array)$data['a_tax'] : null;
        $this->f_deposit = isset($data['f_deposit']) ? (string)$data['f_deposit'] : null;
        $this->hide_application = isset($data['hide_application']) ? (bool)$data['hide_application'] : null;
        $this->i_age_from_month = isset($data['i_age_from_month']) ? (int)$data['i_age_from_month'] : null;
        $this->i_age_from_year = isset($data['i_age_from_year']) ? (int)$data['i_age_from_year'] : null;
        $this->i_age_to_month = isset($data['i_age_to_month']) ? (int)$data['i_age_to_month'] : null;
        $this->i_age_to_year = isset($data['i_age_to_year']) ? (int)$data['i_age_to_year'] : null;
        $this->i_angle = isset($data['i_angle']) ? (int)$data['i_angle'] : null;
        $this->i_book_before = isset($data['i_book_before']) ? (int)$data['i_book_before'] : null;
        $this->i_book_future = isset($data['i_book_future']) ? (int)$data['i_book_future'] : null;
        $this->i_book_open = isset($data['i_book_open']) ? (int)$data['i_book_open'] : null;
        $this->i_book_quick = isset($data['i_book_quick']) ? (int)$data['i_book_quick'] : null;
        $this->i_book_quick_app = isset($data['i_book_quick_app']) ? (int)$data['i_book_quick_app'] : null;
        $this->i_cancel = isset($data['i_cancel']) ? (int)$data['i_cancel'] : null;
        $this->i_grace_period = isset($data['i_grace_period']) ? (int)$data['i_grace_period'] : null;
        $this->i_interval = isset($data['i_interval']) ? (int)$data['i_interval'] : null;
        $this->i_interval_hour = isset($data['i_interval_hour']) ? (int)$data['i_interval_hour'] : null;
        $this->i_interval_minute = isset($data['i_interval_minute']) ? (int)$data['i_interval_minute'] : null;
        $this->i_padding_after_hour = isset($data['i_padding_after_hour']) ? (int)$data['i_padding_after_hour'] : null;
        $this->i_padding_after_minute = isset($data['i_padding_after_minute']) ? (int)$data['i_padding_after_minute'] : null;
        $this->i_padding_before_hour = isset($data['i_padding_before_hour']) ? (int)$data['i_padding_before_hour'] : null;
        $this->i_padding_before_minute = isset($data['i_padding_before_minute']) ? (int)$data['i_padding_before_minute'] : null;
        $this->i_promote = isset($data['i_promote']) ? (int)$data['i_promote'] : null;
        $this->i_promote_fastest_response = isset($data['i_promote_fastest_response']) ? (int)$data['i_promote_fastest_response'] : null;
        $this->i_promote_require_confirm = isset($data['i_promote_require_confirm']) ? (int)$data['i_promote_require_confirm'] : null;
        $this->i_quantity = isset($data['i_quantity']) ? (int)$data['i_quantity'] : null;
        $this->i_service_virtual_auto_start = isset($data['i_service_virtual_auto_start']) ? (int)$data['i_service_virtual_auto_start'] : null;
        $this->i_visit = isset($data['i_visit']) ? (int)$data['i_visit'] : null;
        $this->i_wait_list_limit = isset($data['i_wait_list_limit']) ? (int)$data['i_wait_list_limit'] : null;
        $this->id_age_restrict = isset($data['id_age_restrict']) ? (int)$data['id_age_restrict'] : null;
        $this->id_book_before = isset($data['id_book_before']) ? (int)$data['id_book_before'] : null;
        $this->id_book_future = isset($data['id_book_future']) ? (int)$data['id_book_future'] : null;
        $this->id_book_quick = isset($data['id_book_quick']) ? (int)$data['id_book_quick'] : null;
        $this->id_book_quick_app = isset($data['id_book_quick_app']) ? (int)$data['id_book_quick_app'] : null;
        $this->id_cancel = isset($data['id_cancel']) ? (int)$data['id_cancel'] : null;
        $this->id_grace_period = isset($data['id_grace_period']) ? (int)$data['id_grace_period'] : null;
        $this->id_image = isset($data['id_image']) ? (int)$data['id_image'] : null;
        $this->id_image_icon = isset($data['id_image_icon']) ? (int)$data['id_image_icon'] : null;
        $this->id_image_shape = isset($data['id_image_shape']) ? (int)$data['id_image_shape'] : null;
        $this->id_note = isset($data['id_note']) ? (int)$data['id_note'] : null;
        $this->id_promote = isset($data['id_promote']) ? (int)$data['id_promote'] : null;
        $this->id_promote_fastest_response = isset($data['id_promote_fastest_response']) ? (int)$data['id_promote_fastest_response'] : null;
        $this->id_promote_require_confirm = isset($data['id_promote_require_confirm']) ? (int)$data['id_promote_require_confirm'] : null;
        $this->id_promotion_mode = isset($data['id_promotion_mode']) ? (int)$data['id_promotion_mode'] : null;
        $this->id_service_require = isset($data['id_service_require']) ? (int)$data['id_service_require'] : null;
        $this->id_visit_action = isset($data['id_visit_action']) ? (int)$data['id_visit_action'] : null;
        $this->id_wait_list_promotion = isset($data['id_wait_list_promotion']) ? (int)$data['id_wait_list_promotion'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->is_age_public = isset($data['is_age_public']) ? (bool)$data['is_age_public'] : null;
        $this->is_age_restrict = isset($data['is_age_restrict']) ? (bool)$data['is_age_restrict'] : null;
        $this->is_apply_already_scheduled = isset($data['is_apply_already_scheduled']) ? (bool)$data['is_apply_already_scheduled'] : null;
        $this->is_attend_auto = isset($data['is_attend_auto']) ? (bool)$data['is_attend_auto'] : null;
        $this->is_attend_free = isset($data['is_attend_free']) ? (bool)$data['is_attend_free'] : null;
        $this->is_attend_self = isset($data['is_attend_self']) ? (bool)$data['is_attend_self'] : null;
        $this->is_attend_self_reception = isset($data['is_attend_self_reception']) ? (bool)$data['is_attend_self_reception'] : null;
        $this->is_auto_charge_promotion = isset($data['is_auto_charge_promotion']) ? (bool)$data['is_auto_charge_promotion'] : null;
        $this->is_birthday_update_require = isset($data['is_birthday_update_require']) ? (bool)$data['is_birthday_update_require'] : null;
        $this->is_book = isset($data['is_book']) ? (bool)$data['is_book'] : null;
        $this->is_book_client = isset($data['is_book_client']) ? (bool)$data['is_book_client'] : null;
        $this->is_book_for_guest = isset($data['is_book_for_guest']) ? (bool)$data['is_book_for_guest'] : null;
        $this->is_book_open = isset($data['is_book_open']) ? (bool)$data['is_book_open'] : null;
        $this->is_client_notification = isset($data['is_client_notification']) ? (bool)$data['is_client_notification'] : null;
        $this->is_config = isset($data['is_config']) ? (bool)$data['is_config'] : null;
        $this->is_deposit_percent = isset($data['is_deposit_percent']) ? (bool)$data['is_deposit_percent'] : null;
        $this->is_enable_client_cancel = isset($data['is_enable_client_cancel']) ? (bool)$data['is_enable_client_cancel'] : null;
        $this->is_enable_grace_period = isset($data['is_enable_grace_period']) ? (bool)$data['is_enable_grace_period'] : null;
        $this->is_member_group_book_window = isset($data['is_member_group_book_window']) ? (bool)$data['is_member_group_book_window'] : null;
        $this->is_padding = isset($data['is_padding']) ? (bool)$data['is_padding'] : null;
        $this->is_prevent_booking = isset($data['is_prevent_booking']) ? (bool)$data['is_prevent_booking'] : null;
        $this->is_promote_waive_penalty = isset($data['is_promote_waive_penalty']) ? (bool)$data['is_promote_waive_penalty'] : null;
        $this->is_quick_buy = isset($data['is_quick_buy']) ? (bool)$data['is_quick_buy'] : null;
        $this->is_reconcile_auto = isset($data['is_reconcile_auto']) ? (bool)$data['is_reconcile_auto'] : null;
        $this->is_request_free = isset($data['is_request_free']) ? (bool)$data['is_request_free'] : null;
        $this->is_select = isset($data['is_select']) ? (bool)$data['is_select'] : null;
        $this->is_self_reception = isset($data['is_self_reception']) ? (bool)$data['is_self_reception'] : null;
        $this->is_service_virtual_auto_start = isset($data['is_service_virtual_auto_start']) ? (bool)$data['is_service_virtual_auto_start'] : null;
        $this->is_single_buy = isset($data['is_single_buy']) ? (bool)$data['is_single_buy'] : null;
        $this->is_single_default = isset($data['is_single_default']) ? (bool)$data['is_single_default'] : null;
        $this->is_staff_confirm = isset($data['is_staff_confirm']) ? (bool)$data['is_staff_confirm'] : null;
        $this->is_staff_notification = isset($data['is_staff_notification']) ? (bool)$data['is_staff_notification'] : null;
        $this->is_tax_enable = isset($data['is_tax_enable']) ? (bool)$data['is_tax_enable'] : null;
        $this->is_visit_multiple = isset($data['is_visit_multiple']) ? (bool)$data['is_visit_multiple'] : null;
        $this->is_wait = isset($data['is_wait']) ? (bool)$data['is_wait'] : null;
        $this->is_wait_list_limit = isset($data['is_wait_list_limit']) ? (bool)$data['is_wait_list_limit'] : null;
        $this->is_wait_list_unpaid = isset($data['is_wait_list_unpaid']) ? (bool)$data['is_wait_list_unpaid'] : null;
        $this->k_city = isset($data['k_city']) ? (string)$data['k_city'] : null;
        $this->k_class_tab = isset($data['k_class_tab']) ? (string)$data['k_class_tab'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->k_promotion_default = isset($data['k_promotion_default']) ? (string)$data['k_promotion_default'] : null;
        $this->s_color = isset($data['s_color']) ? (string)$data['s_color'] : null;
        $this->s_color_custom = isset($data['s_color_custom']) ? (string)$data['s_color_custom'] : null;
        $this->s_description = isset($data['s_description']) ? (string)$data['s_description'] : null;
        $this->s_select_prompt = isset($data['s_select_prompt']) ? (string)$data['s_select_prompt'] : null;
        $this->s_title = isset($data['s_title']) ? (string)$data['s_title'] : null;
        $this->text_address = isset($data['text_address']) ? (string)$data['text_address'] : null;
        $this->text_guide = isset($data['text_guide']) ? (string)$data['text_guide'] : null;
        $this->text_postal = isset($data['text_postal']) ? (string)$data['text_postal'] : null;
    }
}
