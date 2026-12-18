<?php

namespace WlSdk\Wl\Login\Attendance;

class AttendanceListByTokenGetResponseListConfirm
{
    /**
     * Information about member.
     *
     * Fields `text_address`, `text_mail`, `text_phone_cell`, `text_phone_home` and `text_phone_work`
     * are returned only if the current user has the {@link \WlSdk\Wl\Privilege\PrivilegeSid} privilege.
     *
     * @var AttendanceListByTokenGetResponseListConfirmInfo|null
     */
    public ?AttendanceListByTokenGetResponseListConfirmInfo $a_info = null;

    /**
     * Information about the user's photo. The information returned has the following structure:
     *
     * @var AttendanceListByTokenGetResponseListConfirmPhoto|null
     */
    public ?AttendanceListByTokenGetResponseListConfirmPhoto $a_photo = null;

    /**
     * Information about a user's current progress. By default, this information isn't sent.
     *
     * @var AttendanceListByTokenGetResponseListConfirmProgress|null
     */
    public ?AttendanceListByTokenGetResponseListConfirmProgress $a_progress = null;

    /**
     * Quiz information that concerns current visit.
     *
     * @var AttendanceListByTokenGetResponseListConfirmQuiz|null
     */
    public ?AttendanceListByTokenGetResponseListConfirmQuiz $a_quiz = null;

    /**
     * A list of information for any associated resources for this visit. Each element:
     *
     * @var AttendanceListByTokenGetResponseListConfirmResource|null
     */
    public ?AttendanceListByTokenGetResponseListConfirmResource $a_resource = null;

    /**
     * The date and time when the client transitioned from the wait list to the active list, in human-readable
     * format. Empty array if the visit is not awaiting confirmation. Each element:
     *
     * @var AttendanceListByTokenGetResponseListConfirmWaitConfirm|null
     */
    public ?AttendanceListByTokenGetResponseListConfirmWaitConfirm $a_wait_confirm = null;

    /**
     * A list of information pertaining to the client's wearables.
     *
     * @var AttendanceListByTokenGetResponseListConfirmWearable|null
     */
    public ?AttendanceListByTokenGetResponseListConfirmWearable $a_wearable = null;

    /**
     * `true` if the visit can be cancelled early with a make-up pass: it is booked and qualifies for a pass under
     * the Make-up Passes policy of the business. `false` otherwise; then the other make-up fields of a booked
     * visit
     * are `false` or empty.
     *
     * @var bool|null
     */
    public ?bool $can_makeup_cancel = null;

    /**
     * `true` if the current user may choose whether to issue the make-up pass of an early cancel: the user has the
     * privilege "Override make-up passes" or is an administrator. `false` if only the default of the policy is
     * accepted, or if the visit does not qualify (`can_makeup_cancel` is `false`).
     *
     * @var bool|null
     */
    public ?bool $can_makeup_override = null;

    /**
     * If `true`, the current user can access this client profile.
     *
     * @var bool|null
     */
    public ?bool $can_profile = null;

    /**
     * The date the session was booked, in UTC.
     *
     * @var string|null
     */
    public ?string $dt_book = null;

    /**
     * The date of the session, in UTC.
     *
     * @var string|null
     */
    public ?string $dt_date = null;

    /**
     * The date the Purchase Option that was used will expire, in UTC.
     *
     * @var string|null
     */
    public ?string $dt_expire = null;

    /**
     * The date the client checked in for the visit, in UTC.
     *
     * @var string|null
     */
    public ?string $dt_register = null;

    /**
     * The date and time in UTC when the last offer of a spot from the wait list (the confirmation email) was sent
     * for the visit, for example `2026-12-10 14:30:00`. An empty string if none is stored: a booking from the wait
     * list and a session that becomes full clear it.
     *
     * @var string|null
     */
    public ?string $dtu_wait_confirm = null;

    /**
     * The date and time in UTC when the visit moved from the wait list to the active list, for example
     * `2026-12-10 14:30:00`. An empty string if the visit did not come from the wait list.
     *
     * @var string|null
     */
    public ?string $dtu_wait_promote = null;

    /**
     * The client age.
     *
     * @var string|null
     */
    public ?string $html_age = null;

    /**
     * The name of the person who booked this visit.
     *
     * @var string|null
     */
    public ?string $html_book_by = null;

    /**
     * The name of the icon to show under gender in the class attendance list.
     *
     * @var string|null
     */
    public ?string $html_gender_class = null;

    /**
     * The client's member ID, if set.
     *
     * @var string|null
     */
    public ?string $html_member = null;

    /**
     * When and where this visit was booked, along with who booked it.
     *
     * @var string|null
     */
    public ?string $html_tooltip_book_by = null;

    /**
     * The default place in the list to show this client. This is a deprecated copy of the `i_order` field.
     *
     * @var int|null
     */
    public ?int $i = null;

    /**
     * The number of visits left on this Purchase Option. This will be `NULL` if there's no limit. Minutes where
     * the attendance restriction of the Purchase Option that leaves the least counts time; see `id_limit_unit`.
     *
     * @var int|null
     */
    public ?int $i_left = null;

    /**
     * The default place in the list to show this client.
     *
     * @var int|null
     */
    public ?int $i_order = null;

    /**
     * The total visits available from this Purchase Option. The limit in minutes where the attendance restriction
     * of the Purchase Option that leaves the least counts time; see `id_limit_unit`.
     *
     * @var int|null
     */
    public ?int $i_total = null;

    /**
     * Number of purchase option usages that was returned to user.
     *
     * @var int|null
     */
    public ?int $i_visit_return = null;

    /**
     * The gender ID of the client. One of the {@link \WlSdk\AGenderSid} constants.
     *
     * @var int|null
     * @see \WlSdk\AGenderSid
     */
    public ?int $id_gender = null;

    /**
     * The unit of `i_left` and `i_total` (WL-97026), one of {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum}
     * constants:
     * {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} where they count visits; {@link
     * \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} or
     * {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} where the attendance restriction of the Purchase
     * Option counts time, the unit in
     * which its limit is set, and {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} for a time pass
     * (`is_duration_pass`); in both
     * cases `i_left` and `i_total` are minutes. {@link \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum} for a visit
     * not paid with a Purchase
     * Option.
     *
     * @var int|null
     * @see \WlSdk\Wl\Promotion\Restriction\LimitUnitEnum
     */
    public ?int $id_limit_unit = null;

    /**
     * If this visit was paid for by an external system, this ID will be set. Otherwise, it will be `0`. One of
     * {@link \WlSdk\Wl\Visit\PassProspectSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Visit\PassProspectSid
     */
    public ?int $id_pass_prospect = null;

    /**
     * The program ID of the Purchase Option. One of the {@link \WlSdk\RsProgramSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsProgramSid
     */
    public ?int $id_program = null;

    /**
     * The status of the visit. One of the {@link \WlSdk\Wl\Visit\VisitSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Visit\VisitSid
     */
    public ?int $id_visit = null;

    /**
     * This will be `true` if the client has attended the visit.
     *
     * @var bool|null
     */
    public ?bool $is_attend = null;

    /**
     * This will be `true` if the Purchase Option used is a duration pass.
     *
     * @var bool|null
     */
    public ?bool $is_duration_pass = null;

    /**
     * This will be `true` if the client has paid a deposit for the visit.
     *
     * @var bool|null
     */
    public ?bool $is_deposit = null;

    /**
     * This will be `true` if the client has canceled the visit early, incurring no penalty.
     * This will be `false` if canceled late or if not canceled at all.
     *
     * @var bool|null
     */
    public ?bool $is_early = null;

    /**
     * This will be `true` if the visit is free.
     *
     * @var bool|null
     */
    public ?bool $is_free = null;

    /**
     * `true` if this visit is paid with a guest pass.
     * When `true`, `text_promotion` contains the formatted guest label instead of the Purchase Option title.
     *
     * @var bool|null
     */
    public ?bool $is_guest = null;

    /**
     * This will be `true` if details on this visit should be hidden from staff members.
     *
     * @var bool|null
     */
    public ?bool $is_hidden = null;

    /**
     * `true` if the client already holds the maximum number of active make-up passes of the policy: by default an
     * early cancel issues no pass then. `false` otherwise, also if the visit does not qualify.
     *
     * @var bool|null
     */
    public ?bool $is_makeup_at_maximum = null;

    /**
     * `true` if the visit is an Early Cancel (Make-up): the client cancelled early, and the visit is used and is
     * not returned to the Purchase Option. `id_visit` gives such a visit as {@link \WlSdk\Wl\Visit\VisitSid}, so
     * this field
     * tells it from a regular early cancel. `false` for any other visit.
     *
     * @var bool|null
     */
    public ?bool $is_makeup_cancel = null;

    /**
     * `true` if the client has reached the purchase limit of the make-up pass, so no pass can be issued.
     * `false` otherwise, also if the visit does not qualify.
     *
     * @var bool|null
     */
    public ?bool $is_makeup_limit = null;

    /**
     * This will be `true` if this visit was cancelled late and a penalty is applied.
     *
     * @var bool|null
     */
    public ?bool $is_penalty = null;

    /**
     * This will be `true` if this was the first visit for the Purchase Option used.
     *
     * @var bool|null
     */
    public ?bool $is_promotion_first = null;

    /**
     * This will be `true` if this was the latest visit for the Purchase Option used.
     *
     * @var bool|null
     */
    public ?bool $is_promotion_last = null;

    /**
     * This will be `true` if the Purchase Option used has no usage limits.
     *
     * @var bool|null
     */
    public ?bool $is_unlimited = null;

    /**
     * This will be `true` if this visit is still considered valid.
     * If visit was removed by the system or a staff member, this will be `false`.
     *
     * @var bool|null
     */
    public ?bool $is_visit = null;

    /**
     * This will be `true` if the visit is on the waiting list.
     *
     * @var bool|null
     */
    public ?bool $is_wait = null;

    /**
     * This will be `true` if the visit is awaiting confirmation.
     *
     * @var bool|null
     */
    public ?bool $is_wait_confirm = null;

    /**
     * `true` if an offer of a spot to this visit expired and the record of that spot is still stored, `false`
     * otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_wait_confirm_expire = null;

    /**
     * This will be `true` if the visit has priority on the wait list.
     *
     * @var bool|null
     */
    public ?bool $is_wait_priority = null;

    /**
     * The key of the location.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * The key of the client's Purchase Option.
     *
     * @var string|null
     */
    public ?string $k_login_promotion = null;

    /**
     * The key of the Purchase Option whose visit was spent when the visit was cancelled early and a make-up pass
     * was issued. Such a visit is returned with `id_visit` {@link \WlSdk\Wl\Visit\VisitSid} and has no
     * `k_login_promotion`. The Purchase Option may belong to another client (a shared pass).
     * An empty string for any other visit, including an early cancel that issued no make-up pass (the client holds
     * the maximum of the make-up passes or reached their purchase limit) and a visit whose status was changed
     * after
     * such a cancel.
     *
     * @var string|null
     */
    public ?string $k_login_promotion_spend = null;

    /**
     * The key of the visit.
     *
     * @var string|null
     */
    public ?string $k_visit = null;

    /**
     * The purchase used to pay for the session. Instance of {@link
     * \WlSdk\Wl\Profile\PurchaseList\PurchaseListElement}.
     * `null` if the visit has no associated purchase or access is denied. Only present when
     * `is_purchase_info_return` is `true`.
     *
     * @var string|null
     */
    public ?string $o_purchase_item = null;

    /**
     * The expiry information for the Purchase Option. This field is deprecated, use the text_ version instead.
     *
     * @var string|null
     */
    public ?string $s_expire = null;

    /**
     * The client's first name. This field is deprecated, use the text_ version instead.
     *
     * @var string|null
     */
    public ?string $s_firstname = null;

    /**
     * The client's last name. This field is deprecated, use the text_ version instead.
     *
     * @var string|null
     */
    public ?string $s_lastname = null;

    /**
     * Any notes tied to the client. This field is deprecated, use the text_ version instead.
     *
     * @var string|null
     */
    public ?string $s_note = null;

    /**
     * The description of the type of Purchase Option. This field is deprecated, use the text_ version instead.
     *
     * @var string|null
     */
    public ?string $s_promotion = null;

    /**
     * The status of background booking for a multi-session block event.
     * One of the following values:
     *
     * @var AttendanceListByTokenGetResponseListConfirmSidBookBackground|null
     */
    public ?AttendanceListByTokenGetResponseListConfirmSidBookBackground $sid_book_background = null;

    /**
     * The expiry information for the Purchase Option.
     *
     * @var string|null
     */
    public ?string $text_expire = null;

    /**
     * The client first name.
     *
     * @var string|null
     */
    public ?string $text_firstname = null;

    /**
     * The client last name.
     *
     * @var string|null
     */
    public ?string $text_lastname = null;

    /**
     * The time left on the Purchase Option, or of its attendance restriction counting time, in hours and minutes,
     * for example `2 h 25 min`. An empty string if the Purchase Option is not of type
     * {@link \WlSdk\RsProgramTypeSid} and its attendance restrictions do not count time, or if it has no
     * time limit.
     *
     * @var string|null
     */
    public ?string $text_left = null;

    /**
     * The sentence of the Make-up pass section of an early cancel, for example "Jane will receive 1 Make-up Class
     * Pass. It expires on Nov 5, 2026.", "Jane already has 2 active make-up passes, which is the maximum." or
     * "Jane has reached the purchase limit for Make-up Class Pass, so no pass will be issued.".
     * An empty string if the visit does not qualify (`can_makeup_cancel` is `false`).
     *
     * @var string|null
     */
    public ?string $text_makeup_pass = null;

    /**
     * The outcome of an Early Cancel (Make-up) (`is_makeup_cancel` is `true`): "Make-up Pass issued" or "No
     * make-up
     * pass issued". When the current user is paid for the session, a middle dot between spaces and "You are paid
     * for this session" follow: the user is the staff member of the appointment or an instructor of the class
     * session, and the own pay rate pays the make-up early cancellations; or the user is neither, has the
     * {@link \WlSdk\Wl\Privilege\PrivilegeSid} privilege, and the pay rate of the staff member of the appointment
     * or of
     * any instructor of the class session pays them. The pay part is never given by
     * {@link \WlSdk\Wl\Login\Attendance\AttendanceListByToken}.
     * An empty string for any other visit.
     *
     * @var string|null
     */
    public ?string $text_makeup_status = null;

    /**
     * Any notes tied to the client.
     *
     * @var string|null
     */
    public ?string $text_note = null;

    /**
     * The phone number the staff calls for a Phone Call booking, in the international E.164 format,
     * for example `+15550101001`.
     * `null` if the visit is not a Phone Call or has no number.
     * The number is returned wherever the visit is returned, like the meeting link of a virtual appointment,
     * also to a caller with a token or a guest application and without the {@link
     * \WlSdk\Wl\Privilege\PrivilegeSid}
     * privilege.
     *
     * @var string|null
     */
    public ?string $text_phone = null;

    /**
     * Title of purchase option usages of that was returned to user.
     *
     * @var string|null
     */
    public ?string $text_promotion_return = null;

    /**
     * The description of the type of Purchase Option.
     * When `is_guest` is `true`, this contains a formatted label such as "Guest of [Member Name] - [Pass Name]"
     * instead of the raw Purchase Option title.
     *
     * @var string|null
     */
    public ?string $text_promotion = null;

    /**
     * The title of the Purchase Option whose visit was spent when the visit was cancelled early and a make-up pass
     * was issued, see `k_login_promotion_spend`. The plain title, without the guest label of `text_promotion`.
     * An empty string when `k_login_promotion_spend` is empty.
     *
     * @var string|null
     */
    public ?string $text_promotion_spend = null;

    /**
     * The Purchase Option restriction description. It can be empty string when the Purchase Option has no
     * restrictions.
     *
     * @var string|null
     */
    public ?string $text_restrict_title = null;

    /**
     * The class visit status.
     *
     * @var string|null
     */
    public ?string $text_visit_status_class = null;

    /**
     * The icon to use for the class visit status.
     *
     * @var string|null
     */
    public ?string $text_visit_status_icon = null;

    /**
     * The wearable device ID.
     *
     * @var string|null
     */
    public ?string $text_wearable = null;

    /**
     * The client user key.
     *
     * @var string|null
     */
    public ?string $uid = null;

    /**
     * The key of the user who made the booking.
     * If differing from `uid`, the booking could have been made by a staff or family member.
     *
     * @var string|null
     */
    public ?string $uid_book = null;

    /**
     * The URL that can be used to cancel the visit.
     *
     * @var string|null
     */
    public ?string $url_cancel = null;

    /**
     * The URL that can be used by an admin to cancel the visit.
     *
     * @var string|null
     */
    public ?string $url_cancel_admin = null;

    /**
     * The URL that for the user's page.
     *
     * @var string|null
     */
    public ?string $url_login_view = null;

    /**
     * The URL to a page for sending an email to the client.
     *
     * @var string|null
     */
    public ?string $url_mail = null;

    /**
     * The URL that for the client's profile.
     *
     * @var string|null
     */
    public ?string $url_profile = null;

    public function __construct(array $data)
    {
        $this->a_info = isset($data['a_info']) ? new AttendanceListByTokenGetResponseListConfirmInfo((array)$data['a_info']) : null;
        $this->a_photo = isset($data['a_photo']) ? new AttendanceListByTokenGetResponseListConfirmPhoto((array)$data['a_photo']) : null;
        $this->a_progress = isset($data['a_progress']) ? new AttendanceListByTokenGetResponseListConfirmProgress((array)$data['a_progress']) : null;
        $this->a_quiz = isset($data['a_quiz']) ? new AttendanceListByTokenGetResponseListConfirmQuiz((array)$data['a_quiz']) : null;
        $this->a_resource = isset($data['a_resource']) ? new AttendanceListByTokenGetResponseListConfirmResource((array)$data['a_resource']) : null;
        $this->a_wait_confirm = isset($data['a_wait_confirm']) ? new AttendanceListByTokenGetResponseListConfirmWaitConfirm((array)$data['a_wait_confirm']) : null;
        $this->a_wearable = isset($data['a_wearable']) ? new AttendanceListByTokenGetResponseListConfirmWearable((array)$data['a_wearable']) : null;
        $this->can_makeup_cancel = isset($data['can_makeup_cancel']) ? (bool)$data['can_makeup_cancel'] : null;
        $this->can_makeup_override = isset($data['can_makeup_override']) ? (bool)$data['can_makeup_override'] : null;
        $this->can_profile = isset($data['can_profile']) ? (bool)$data['can_profile'] : null;
        $this->dt_book = isset($data['dt_book']) ? (string)$data['dt_book'] : null;
        $this->dt_date = isset($data['dt_date']) ? (string)$data['dt_date'] : null;
        $this->dt_expire = isset($data['dt_expire']) ? (string)$data['dt_expire'] : null;
        $this->dt_register = isset($data['dt_register']) ? (string)$data['dt_register'] : null;
        $this->dtu_wait_confirm = isset($data['dtu_wait_confirm']) ? (string)$data['dtu_wait_confirm'] : null;
        $this->dtu_wait_promote = isset($data['dtu_wait_promote']) ? (string)$data['dtu_wait_promote'] : null;
        $this->html_age = isset($data['html_age']) ? (string)$data['html_age'] : null;
        $this->html_book_by = isset($data['html_book_by']) ? (string)$data['html_book_by'] : null;
        $this->html_gender_class = isset($data['html_gender_class']) ? (string)$data['html_gender_class'] : null;
        $this->html_member = isset($data['html_member']) ? (string)$data['html_member'] : null;
        $this->html_tooltip_book_by = isset($data['html_tooltip_book_by']) ? (string)$data['html_tooltip_book_by'] : null;
        $this->i = isset($data['i']) ? (int)$data['i'] : null;
        $this->i_left = isset($data['i_left']) ? (int)$data['i_left'] : null;
        $this->i_order = isset($data['i_order']) ? (int)$data['i_order'] : null;
        $this->i_total = isset($data['i_total']) ? (int)$data['i_total'] : null;
        $this->i_visit_return = isset($data['i_visit_return']) ? (int)$data['i_visit_return'] : null;
        $this->id_gender = isset($data['id_gender']) ? (int)$data['id_gender'] : null;
        $this->id_limit_unit = isset($data['id_limit_unit']) ? (int)$data['id_limit_unit'] : null;
        $this->id_pass_prospect = isset($data['id_pass_prospect']) ? (int)$data['id_pass_prospect'] : null;
        $this->id_program = isset($data['id_program']) ? (int)$data['id_program'] : null;
        $this->id_visit = isset($data['id_visit']) ? (int)$data['id_visit'] : null;
        $this->is_attend = isset($data['is_attend']) ? (bool)$data['is_attend'] : null;
        $this->is_duration_pass = isset($data['is_duration_pass']) ? (bool)$data['is_duration_pass'] : null;
        $this->is_deposit = isset($data['is_deposit']) ? (bool)$data['is_deposit'] : null;
        $this->is_early = isset($data['is_early']) ? (bool)$data['is_early'] : null;
        $this->is_free = isset($data['is_free']) ? (bool)$data['is_free'] : null;
        $this->is_guest = isset($data['is_guest']) ? (bool)$data['is_guest'] : null;
        $this->is_hidden = isset($data['is_hidden']) ? (bool)$data['is_hidden'] : null;
        $this->is_makeup_at_maximum = isset($data['is_makeup_at_maximum']) ? (bool)$data['is_makeup_at_maximum'] : null;
        $this->is_makeup_cancel = isset($data['is_makeup_cancel']) ? (bool)$data['is_makeup_cancel'] : null;
        $this->is_makeup_limit = isset($data['is_makeup_limit']) ? (bool)$data['is_makeup_limit'] : null;
        $this->is_penalty = isset($data['is_penalty']) ? (bool)$data['is_penalty'] : null;
        $this->is_promotion_first = isset($data['is_promotion_first']) ? (bool)$data['is_promotion_first'] : null;
        $this->is_promotion_last = isset($data['is_promotion_last']) ? (bool)$data['is_promotion_last'] : null;
        $this->is_unlimited = isset($data['is_unlimited']) ? (bool)$data['is_unlimited'] : null;
        $this->is_visit = isset($data['is_visit']) ? (bool)$data['is_visit'] : null;
        $this->is_wait = isset($data['is_wait']) ? (bool)$data['is_wait'] : null;
        $this->is_wait_confirm = isset($data['is_wait_confirm']) ? (bool)$data['is_wait_confirm'] : null;
        $this->is_wait_confirm_expire = isset($data['is_wait_confirm_expire']) ? (bool)$data['is_wait_confirm_expire'] : null;
        $this->is_wait_priority = isset($data['is_wait_priority']) ? (bool)$data['is_wait_priority'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->k_login_promotion = isset($data['k_login_promotion']) ? (string)$data['k_login_promotion'] : null;
        $this->k_login_promotion_spend = isset($data['k_login_promotion_spend']) ? (string)$data['k_login_promotion_spend'] : null;
        $this->k_visit = isset($data['k_visit']) ? (string)$data['k_visit'] : null;
        $this->o_purchase_item = isset($data['o_purchase_item']) ? (string)$data['o_purchase_item'] : null;
        $this->s_expire = isset($data['s_expire']) ? (string)$data['s_expire'] : null;
        $this->s_firstname = isset($data['s_firstname']) ? (string)$data['s_firstname'] : null;
        $this->s_lastname = isset($data['s_lastname']) ? (string)$data['s_lastname'] : null;
        $this->s_note = isset($data['s_note']) ? (string)$data['s_note'] : null;
        $this->s_promotion = isset($data['s_promotion']) ? (string)$data['s_promotion'] : null;
        $this->sid_book_background = isset($data['sid_book_background']) ? new AttendanceListByTokenGetResponseListConfirmSidBookBackground((array)$data['sid_book_background']) : null;
        $this->text_expire = isset($data['text_expire']) ? (string)$data['text_expire'] : null;
        $this->text_firstname = isset($data['text_firstname']) ? (string)$data['text_firstname'] : null;
        $this->text_lastname = isset($data['text_lastname']) ? (string)$data['text_lastname'] : null;
        $this->text_left = isset($data['text_left']) ? (string)$data['text_left'] : null;
        $this->text_makeup_pass = isset($data['text_makeup_pass']) ? (string)$data['text_makeup_pass'] : null;
        $this->text_makeup_status = isset($data['text_makeup_status']) ? (string)$data['text_makeup_status'] : null;
        $this->text_note = isset($data['text_note']) ? (string)$data['text_note'] : null;
        $this->text_phone = isset($data['text_phone']) ? (string)$data['text_phone'] : null;
        $this->text_promotion_return = isset($data['text_promotion_return']) ? (string)$data['text_promotion_return'] : null;
        $this->text_promotion = isset($data['text_promotion']) ? (string)$data['text_promotion'] : null;
        $this->text_promotion_spend = isset($data['text_promotion_spend']) ? (string)$data['text_promotion_spend'] : null;
        $this->text_restrict_title = isset($data['text_restrict_title']) ? (string)$data['text_restrict_title'] : null;
        $this->text_visit_status_class = isset($data['text_visit_status_class']) ? (string)$data['text_visit_status_class'] : null;
        $this->text_visit_status_icon = isset($data['text_visit_status_icon']) ? (string)$data['text_visit_status_icon'] : null;
        $this->text_wearable = isset($data['text_wearable']) ? (string)$data['text_wearable'] : null;
        $this->uid = isset($data['uid']) ? (string)$data['uid'] : null;
        $this->uid_book = isset($data['uid_book']) ? (string)$data['uid_book'] : null;
        $this->url_cancel = isset($data['url-cancel']) ? (string)$data['url-cancel'] : null;
        $this->url_cancel_admin = isset($data['url-cancel-admin']) ? (string)$data['url-cancel-admin'] : null;
        $this->url_login_view = isset($data['url-login-view']) ? (string)$data['url-login-view'] : null;
        $this->url_mail = isset($data['url-mail']) ? (string)$data['url-mail'] : null;
        $this->url_profile = isset($data['url-profile']) ? (string)$data['url-profile'] : null;
    }
}
