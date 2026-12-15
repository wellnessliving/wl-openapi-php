<?php

namespace WlSdk\Wl\Business\Config;

/**
 * Response from GET
 */
class BusinessPolicyGetResponse
{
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
     * @var BusinessPolicyGetResponsePenalty[]|null
     */
    public ?array $a_penalty = null;

    /**
     * The purchase options to which a visit is returned on a late cancellation, while `can_return_penalty` is
     * `true`.
     *
     * The keys of the purchase options as the business policy stores them, so a purchase option removed since may
     * be
     * listed. A purchase of a client that is based on another purchase option is matched by the key of that base
     * purchase option. A late cancellation that is waived because the client was promoted from the wait list
     * always
     * returns the visit, whatever this list holds.
     *
     * @var string[]|null
     */
    public ?array $a_return_penalty = null;

    /**
     * The purchase options to which a visit is returned on a no-show, while `can_return_truancy` is `true`.
     *
     * The keys of the purchase options as the business policy stores them, so a purchase option removed since may
     * be
     * listed. A purchase of a client that is based on another purchase option is matched by the key of that base
     * purchase option.
     *
     * @var string[]|null
     */
    public ?array $a_return_truancy = null;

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
     * Whether a visit is returned to the purchase option of the client on a late cancellation, the setting "Return
     * visit on late cancel". `false` if the visit stays used.
     *
     * The visit is returned only for the purchase options of `a_return_penalty`, except a late cancellation that
     * is
     * waived because the client was promoted from the wait list: it always returns the visit.
     *
     * @var bool|null
     */
    public ?bool $can_return_penalty = null;

    /**
     * Whether a visit is returned to the purchase option of the client on a no-show, the setting "Return visit on
     * no-show". `false` if the visit stays used.
     *
     * The visit is returned only for the purchase options of `a_return_truancy`.
     *
     * @var bool|null
     */
    public ?bool $can_return_truancy = null;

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

    public function __construct(array $data)
    {
        $this->a_member_group_book_window = isset($data['a_member_group_book_window']) ? (array)$data['a_member_group_book_window'] : null;
        $this->a_penalty = isset($data['a_penalty']) ? array_map(static fn ($item) => new BusinessPolicyGetResponsePenalty((array)$item), (array)$data['a_penalty']) : null;
        $this->a_return_penalty = isset($data['a_return_penalty']) ? (array)$data['a_return_penalty'] : null;
        $this->a_return_truancy = isset($data['a_return_truancy']) ? (array)$data['a_return_truancy'] : null;
        $this->a_wait_service = isset($data['a_wait_service']) ? (array)$data['a_wait_service'] : null;
        $this->can_return_penalty = isset($data['can_return_penalty']) ? (bool)$data['can_return_penalty'] : null;
        $this->can_return_truancy = isset($data['can_return_truancy']) ? (bool)$data['can_return_truancy'] : null;
        $this->i_book_before = isset($data['i_book_before']) ? (int)$data['i_book_before'] : null;
        $this->i_book_future = isset($data['i_book_future']) ? (int)$data['i_book_future'] : null;
        $this->i_book_in_progress = isset($data['i_book_in_progress']) ? (int)$data['i_book_in_progress'] : null;
        $this->i_cancel = isset($data['i_cancel']) ? (int)$data['i_cancel'] : null;
        $this->i_cancel_attendance = isset($data['i_cancel_attendance']) ? (int)$data['i_cancel_attendance'] : null;
        $this->i_cancel_attendance_check = isset($data['i_cancel_attendance_check']) ? (int)$data['i_cancel_attendance_check'] : null;
        $this->i_grace_period = isset($data['i_grace_period']) ? (int)$data['i_grace_period'] : null;
        $this->i_promote = isset($data['i_promote']) ? (int)$data['i_promote'] : null;
        $this->i_promote_fastest_response = isset($data['i_promote_fastest_response']) ? (int)$data['i_promote_fastest_response'] : null;
        $this->i_promote_require_confirm = isset($data['i_promote_require_confirm']) ? (int)$data['i_promote_require_confirm'] : null;
        $this->i_wait_list_limit = isset($data['i_wait_list_limit']) ? (int)$data['i_wait_list_limit'] : null;
        $this->id_book_before = isset($data['id_book_before']) ? (int)$data['id_book_before'] : null;
        $this->id_book_future = isset($data['id_book_future']) ? (int)$data['id_book_future'] : null;
        $this->id_cancel = isset($data['id_cancel']) ? (int)$data['id_cancel'] : null;
        $this->id_cancel_attendance_check = isset($data['id_cancel_attendance_check']) ? (int)$data['id_cancel_attendance_check'] : null;
        $this->id_grace_period = isset($data['id_grace_period']) ? (int)$data['id_grace_period'] : null;
        $this->id_promote = isset($data['id_promote']) ? (int)$data['id_promote'] : null;
        $this->id_promote_fastest_response = isset($data['id_promote_fastest_response']) ? (int)$data['id_promote_fastest_response'] : null;
        $this->id_promote_require_confirm = isset($data['id_promote_require_confirm']) ? (int)$data['id_promote_require_confirm'] : null;
        $this->id_wait_list_promotion = isset($data['id_wait_list_promotion']) ? (int)$data['id_wait_list_promotion'] : null;
        $this->is_auto_charge_promotion = isset($data['is_auto_charge_promotion']) ? (bool)$data['is_auto_charge_promotion'] : null;
        $this->is_auto_charge_promotion_default = isset($data['is_auto_charge_promotion_default']) ? (bool)$data['is_auto_charge_promotion_default'] : null;
        $this->is_book_in_progress = isset($data['is_book_in_progress']) ? (bool)$data['is_book_in_progress'] : null;
        $this->is_cancel_attendance = isset($data['is_cancel_attendance']) ? (bool)$data['is_cancel_attendance'] : null;
        $this->is_enable_client_cancel = isset($data['is_enable_client_cancel']) ? (bool)$data['is_enable_client_cancel'] : null;
        $this->is_enable_grace_period = isset($data['is_enable_grace_period']) ? (bool)$data['is_enable_grace_period'] : null;
        $this->is_member_group_book_window = isset($data['is_member_group_book_window']) ? (bool)$data['is_member_group_book_window'] : null;
        $this->is_promote_waive_penalty = isset($data['is_promote_waive_penalty']) ? (bool)$data['is_promote_waive_penalty'] : null;
        $this->is_wait = isset($data['is_wait']) ? (bool)$data['is_wait'] : null;
        $this->is_wait_list_limit = isset($data['is_wait_list_limit']) ? (bool)$data['is_wait_list_limit'] : null;
        $this->is_wait_list_unpaid = isset($data['is_wait_list_unpaid']) ? (bool)$data['is_wait_list_unpaid'] : null;
        $this->show_cancel_attendance = isset($data['show_cancel_attendance']) ? (bool)$data['show_cancel_attendance'] : null;
    }
}
