<?php

namespace WlSdk\Wl\Business\Config;

class BusinessPolicyPostRequest
{
    /**
     * Key of the business.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Custom booking windows of the client groups: how long before a session the clients of a group may book it.
     *
     * The keys are the keys of the client groups of the business
     * . Each value:
     *
     * The windows are used while `is_member_group_book_window` is `true`. An empty list turns the custom booking
     * windows off.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var array|null
     */
    public ?array $a_member_group_book_window = null;

    /**
     * The penalties for a late cancellation and a no-show. Each element:
     *
     * In a request, a key that a penalty does not have takes its default value. The list replaces all the
     * penalties
     * of the business; an empty list removes them.
     *
     * `null` in a request keeps the penalties that the business has. The result always has a value.
     *
     * @var array[]|null
     */
    public ?array $a_penalty = null;

    /**
     * The services that have a wait list.
     *
     * The keys are the IDs of the services, of {@link \WlSdk\Wl\Service\ServiceSid} constants: classes, events,
     * appointments and assets.
     * Each value is `1` if the service has a wait list, `0` otherwise. A service that is not in the list has no
     * wait
     * list. While `is_wait` is `true` at least one service must be listed.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var array|null
     */
    public ?array $a_wait_service = null;

    /**
     * How long before the start of a session the clients may book it at the latest, in the unit of
     * `id_book_before`.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     */
    public ?int $i_book_before = null;

    /**
     * How long before the start of a session the clients may book it at the earliest, in the unit of
     * `id_book_future`. Must not be less than `i_book_before`.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     */
    public ?int $i_book_future = null;

    /**
     * For how many minutes after its start a session may be booked, while `is_book_in_progress` is `true`.
     *
     * `null` in a request keeps the value that the business has. `0` keeps it too. The result always has a value.
     *
     * @var int|null
     */
    public ?int $i_book_in_progress = null;

    /**
     * The late cancellation period: a cancellation later than this time before the start of a session is late. In
     * the
     * unit of `id_cancel`.
     *
     * While `is_enable_client_cancel` is `false` the value that the business has is kept.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     */
    public ?int $i_cancel = null;

    /**
     * The low attendance cancellation: a class session is cancelled if fewer clients than this are booked.
     *
     * While `is_cancel_attendance` is `false` the value that the business has is kept.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     */
    public ?int $i_cancel_attendance = null;

    /**
     * The low attendance cancellation: how long before the start of a session the bookings are counted, in the
     * unit of
     * `id_cancel_attendance_check`. From 1 hour to 7 days.
     *
     * While `is_cancel_attendance` is `false` the value that the business has is kept.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     */
    public ?int $i_cancel_attendance_check = null;

    /**
     * The grace period, in the unit of `id_grace_period`.
     *
     * While `is_enable_grace_period` is `false` the value that the business has is kept.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     */
    public ?int $i_grace_period = null;

    /**
     * The automatic promotion from the wait list: how long before the start of a session the clients are promoted,
     * in
     * the unit of `id_promote`.
     *
     * Kept as the business has it while another promotion mode is chosen in `id_wait_list_promotion`.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     */
    public ?int $i_promote = null;

    /**
     * The promotion to the fastest response: how long before the start of a session the clients of the wait list
     * are
     * asked, in the unit of `id_promote_fastest_response`.
     *
     * Kept as the business has it while another promotion mode is chosen in `id_wait_list_promotion`.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     */
    public ?int $i_promote_fastest_response = null;

    /**
     * The promotion in the order of priority with a confirmation: how long a client has to confirm the promotion,
     * in
     * the unit of `id_promote_require_confirm`.
     *
     * Kept as the business has it while another promotion mode is chosen in `id_wait_list_promotion`.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     */
    public ?int $i_promote_require_confirm = null;

    /**
     * The capacity of the wait list of a session, while `is_wait_list_limit` is `true`.
     *
     * While `is_wait_list_limit` is `false` the value that the business has is kept.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     */
    public ?int $i_wait_list_limit = null;

    /**
     * Unit of `i_book_before`. One of {@link \WlSdk\ADurationSid} constants: minutes, hours, days, weeks or
     * months.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_book_before = null;

    /**
     * Unit of `i_book_future`. One of {@link \WlSdk\ADurationSid} constants: minutes, hours, days, weeks or
     * months.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_book_future = null;

    /**
     * Unit of `i_cancel`. One of {@link \WlSdk\ADurationSid} constants: minutes, hours, days, weeks or months.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_cancel = null;

    /**
     * Unit of `i_cancel_attendance_check`. One of {@link \WlSdk\ADurationSid} constants: hours or days.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_cancel_attendance_check = null;

    /**
     * Unit of `i_grace_period`. One of {@link \WlSdk\ADurationSid} constants: minutes, hours, days, weeks or
     * months.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_grace_period = null;

    /**
     * Unit of `i_promote`. One of {@link \WlSdk\ADurationSid} constants: minutes, hours, days, weeks or months.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_promote = null;

    /**
     * Unit of `i_promote_fastest_response`. One of {@link \WlSdk\ADurationSid} constants: minutes, hours, days,
     * weeks or
     * months.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_promote_fastest_response = null;

    /**
     * Unit of `i_promote_require_confirm`. One of {@link \WlSdk\ADurationSid} constants: minutes, hours, days,
     * weeks or
     * months.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_promote_require_confirm = null;

    /**
     * How the clients are promoted from the wait list. One of {@link
     * \WlSdk\Wl\Business\Policy\BusinessPolicyWaitListPromotionEnum} constants.
     *
     * The timing of the chosen mode is in `i_promote`, `i_promote_fastest_response` or
     * `i_promote_require_confirm`.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\Wl\Business\Policy\BusinessPolicyWaitListPromotionEnum
     */
    public ?int $id_wait_list_promotion = null;

    /**
     * `true` to apply the late cancellation period also to the visits that are booked already, `false` to apply it
     * only to the bookings made after the change.
     *
     * @var bool|null
     */
    public ?bool $is_apply_already_scheduled = null;

    /**
     * Whether a client promoted from the wait list is charged automatically.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_auto_charge_promotion = null;

    /**
     * Whether the automatic charge of a promoted client is chosen by default when a client joins the wait list.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_auto_charge_promotion_default = null;

    /**
     * Whether a session may be booked after its start, during `i_book_in_progress` minutes.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_book_in_progress = null;

    /**
     * Whether class sessions are cancelled automatically when fewer than `i_cancel_attendance` clients are booked.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_cancel_attendance = null;

    /**
     * Whether the clients may cancel their bookings themselves.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_enable_client_cancel = null;

    /**
     * Whether the grace period of `i_grace_period` is on.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_enable_grace_period = null;

    /**
     * Whether the custom booking windows of the client groups, `a_member_group_book_window`, are on.
     *
     * The windows are turned off when the list of the windows is empty.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_member_group_book_window = null;

    /**
     * Whether a client promoted from the wait list after the start of the late cancellation period gets no
     * penalty.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_promote_waive_penalty = null;

    /**
     * Whether the wait list is on.
     *
     * Turning the wait list off turns off its capacity, `is_wait_list_limit`.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_wait = null;

    /**
     * Whether the capacity of the wait list, `i_wait_list_limit`, is on.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_wait_list_limit = null;

    /**
     * Whether a client may join the wait list without paying.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_wait_list_unpaid = null;

    /**
     * Whether a session cancelled for low attendance stays on the schedule of the clients as cancelled. `false` if
     * the
     * clients no longer see it.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $show_cancel_attendance = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'a_member_group_book_window' => $this->a_member_group_book_window,
            'a_penalty' => $this->a_penalty,
            'a_wait_service' => $this->a_wait_service,
            'i_book_before' => $this->i_book_before,
            'i_book_future' => $this->i_book_future,
            'i_book_in_progress' => $this->i_book_in_progress,
            'i_cancel' => $this->i_cancel,
            'i_cancel_attendance' => $this->i_cancel_attendance,
            'i_cancel_attendance_check' => $this->i_cancel_attendance_check,
            'i_grace_period' => $this->i_grace_period,
            'i_promote' => $this->i_promote,
            'i_promote_fastest_response' => $this->i_promote_fastest_response,
            'i_promote_require_confirm' => $this->i_promote_require_confirm,
            'i_wait_list_limit' => $this->i_wait_list_limit,
            'id_book_before' => $this->id_book_before,
            'id_book_future' => $this->id_book_future,
            'id_cancel' => $this->id_cancel,
            'id_cancel_attendance_check' => $this->id_cancel_attendance_check,
            'id_grace_period' => $this->id_grace_period,
            'id_promote' => $this->id_promote,
            'id_promote_fastest_response' => $this->id_promote_fastest_response,
            'id_promote_require_confirm' => $this->id_promote_require_confirm,
            'id_wait_list_promotion' => $this->id_wait_list_promotion,
            'is_apply_already_scheduled' => $this->is_apply_already_scheduled,
            'is_auto_charge_promotion' => $this->is_auto_charge_promotion,
            'is_auto_charge_promotion_default' => $this->is_auto_charge_promotion_default,
            'is_book_in_progress' => $this->is_book_in_progress,
            'is_cancel_attendance' => $this->is_cancel_attendance,
            'is_enable_client_cancel' => $this->is_enable_client_cancel,
            'is_enable_grace_period' => $this->is_enable_grace_period,
            'is_member_group_book_window' => $this->is_member_group_book_window,
            'is_promote_waive_penalty' => $this->is_promote_waive_penalty,
            'is_wait' => $this->is_wait,
            'is_wait_list_limit' => $this->is_wait_list_limit,
            'is_wait_list_unpaid' => $this->is_wait_list_unpaid,
            'show_cancel_attendance' => $this->show_cancel_attendance,
            ],
            static fn ($v) => $v !== null
        );
    }
}
