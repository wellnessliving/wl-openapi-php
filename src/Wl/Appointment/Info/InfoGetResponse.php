<?php

namespace WlSdk\Wl\Appointment\Info;

/**
 * Response from GET
 */
class InfoGetResponse
{
    /**
     * Next appointment data, or empty array if there are no appointments in the future:
     *
     * @var InfoGetResponseNext|null
     */
    public ?InfoGetResponseNext $a_next = null;

    /**
     * Previous appointment data, or empty array if there are no appointments in the past:
     *
     * @var InfoGetResponsePrevious|null
     */
    public ?InfoGetResponsePrevious $a_previous = null;

    /**
     * List of questions and answers:
     *
     * @var InfoGetResponseQuestion[]|null
     */
    public ?array $a_question = null;

    /**
     * Repeat settings for appointment reschedule.
     *
     * Empty array for non-recurring appointment.
     *
     * Has next keys:
     *
     * @var InfoGetResponseRepeat|null
     */
    public ?InfoGetResponseRepeat $a_repeat = null;

    /**
     * How the request of the appointment was answered and who answered it, or `null` if the appointment was not
     * requested or its request is not answered yet:
     *
     * The first answer counts for every staff member of an appointment of several staff members, so this tells a
     * staff member who answers later that the request was answered already, by whom and how. It is given to a
     * staff
     * member of the business or an administrator only, `null` for a client.
     *
     * @var InfoGetResponseRequestAnswer|null
     */
    public ?InfoGetResponseRequestAnswer $a_request_answer = null;

    /**
     * List of assets used by this appointment. Each element contains:
     *
     * @var InfoGetResponseResource[]|null
     */
    public ?array $a_resource = null;

    /**
     * List of appointment add-ons. Every element has next keys:
     *
     * @var InfoGetResponseShopProductOption[]|null
     */
    public ?array $a_shop_product_option = null;

    /**
     * Staff members who conduct this appointment: the main staff member first (the one of `uid_staff`), then the
     * others in their order. Empty if no staff member conducts it (an asset is booked).
     *
     * @var string[]|null
     */
    public ?array $a_uid_staff_list = null;

    /**
     * Preview of the note of the visit of this appointment, as the staff see it when they hover over the
     * appointment
     * on the schedule.
     *
     * `null` if the visit has no note, if the current user may not view the appointment as staff (a client who
     * reads their own appointment), if the current user is an admin of `WellnessLiving`, and if the current user
     * is
     * staff who have neither the privilege to view nor the privilege to edit the notes of visits. Otherwise:
     *
     * @var InfoGetResponseVisitNote|null
     */
    public ?InfoGetResponseVisitNote $a_visit_note = null;

    /**
     * Date/time of appointment in location timezone.
     *
     * @var string|null
     */
    public ?string $dt_date_local = null;

    /**
     * Date and time when the booking was made, in UTC, in MySQL format.
     *
     * Returned only to staff with the privilege to view the appointment.
     * `null` for every other user, or when the date of the booking is not known.
     *
     * @var string|null
     */
    public ?string $dtu_book = null;

    /**
     * The date and time when the appointment was cancelled, in UTC in MySQL format, for example `2026-03-06
     * 09:00:00`.
     *
     * An empty string if the appointment is not cancelled (also if it is marked as a no-show and was not
     * cancelled),
     * and if the current user has no staff access to the appointment (a client who reads their own appointment).
     *
     * @var string|null
     */
    public ?string $dtu_cancel = null;

    /**
     * Background color of the appointment on the schedule (RGB).
     *
     * Uses the service color, or the asset color for a booking with no service.
     *
     * @var int|null
     */
    public ?int $i_color_background = null;

    /**
     * Border color of the appointment on the schedule (RGB).
     *
     * Uses the service color, or the asset color for a booking with no service.
     *
     * @var int|null
     */
    public ?int $i_color_border = null;

    /**
     * Appointment duration (in minutes).
     *
     * @var int|null
     */
    public ?int $i_duration = null;

    /**
     * Index of booked asset.
     *
     * @var int|null
     */
    public ?int $i_index = null;

    /**
     * Status of appointment payment. One of {@link \WlSdk\RsAppointmentPaySid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsAppointmentPaySid
     */
    public ?int $id_appointment_pay = null;

    /**
     * Virtual provider ID.
     *
     * `null` for non-virtual services.
     *
     * @var int|null
     * @see \WlSdk\Wl\Virtual\VirtualProviderSid
     */
    public ?int $id_virtual_provider = null;

    /**
     * Whether a user marked the appointment as cancelled or as a no-show.
     *
     * `true` if a user marked it: a staff member, or a user who is not an active staff member of the business
     * (then
     * `text_cancel_name` is `Admin`). `false` if no user marked it: the automatic attendance tracking did, or the
     * system removed a request of the appointment that was neither approved nor denied (then `text_cancel_name`
     * says
     * that the request was not paid or approved in time). The schedule shows the first case as "Marked as ... by
     * ..."
     * and the second one as "Marked as ... via ...".
     *
     * Also `false` if the appointment is not marked as cancelled (early or late) or as a no-show, and if the
     * current
     * user has no staff access to the appointment (a client who reads their own appointment).
     *
     * @var bool|null
     */
    public ?bool $is_cancel_staff = null;

    /**
     * Whether the booking was made as a Phone Call.
     *
     * This is the type of the service at the time of booking. It stays `true` after the service is switched to
     * another type,
     * so it can differ from `id_virtual_provider`. `false` otherwise (in-person, virtual, class visits).
     *
     * @var bool|null
     */
    public ?bool $is_phone_call = null;

    /**
     * Whether the service is virtual.
     *
     * `null` for non-virtual services.
     *
     * @var bool|null
     */
    public ?bool $is_virtual = null;

    /**
     * Location key.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * Purchased promotion which provides this appointment.
     *
     * @var string|null
     */
    public ?string $k_login_promotion = null;

    /**
     * Asset key.
     *
     * @var string|null
     */
    public ?string $k_resource = null;

    /**
     * Asset category key.
     *
     * @var string|null
     */
    public ?string $k_resource_type = null;

    /**
     * Service key.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    /**
     * Service category key.
     *
     * @var string|null
     */
    public ?string $k_service_category = null;

    /**
     * Purchased drop-in which provides this appointment.
     *
     * @var string|null
     */
    public ?string $k_session_pass = null;

    /**
     * Staff member who conducts this appointment.
     *
     * Deprecated: returned only for a limited list of third-party apps to keep backward compatibility.
     * Use `uid_staff` instead.
     *
     * @var string|null
     */
    public ?string $k_staff = null;

    /**
     * Who made the booking, as plain text, the same as the class roster shows it.
     *
     * The full name of the staff member, the client or the relative who booked, or a label such as `AI`,
     * `GymPass`,
     * `System` or `Admin`. The labels are translated into the language of the user.
     *
     * Returned only to staff with the privilege to view the appointment.
     * `null` for every other user.
     *
     * @var string|null
     */
    public ?string $text_book_by = null;

    /**
     * Who marked the appointment as cancelled or as a no-show, translated to the language of the current user.
     *
     * The full name of the staff member who marked it. `Admin` if the user who marked it is not an active staff
     * member
     * of the business. If no user marked it (see `is_cancel_staff`): `automatic removal of a request that was not
     * paid
     * or approved in time` if the system removed a request of the appointment that was neither approved nor
     * denied,
     * and `automatic attendance tracking` otherwise.
     *
     * An empty string if the appointment is not marked as cancelled (early or late) or as a no-show, and if the
     * current user has no staff access to the appointment (a client who reads their own appointment).
     *
     * @var string|null
     */
    public ?string $text_cancel_name = null;

    /**
     * The reason of the cancel, as it was entered when the appointment was cancelled.
     *
     * An empty string if no reason was given, if the appointment is not marked as cancelled (early or late) or as
     * a
     * no-show, and if the current user has no staff access to the appointment (a client who reads their
     * own appointment).
     *
     * @var string|null
     */
    public ?string $text_cancel_reason = null;

    /**
     * Phone number the staff calls for this Phone Call booking.
     *
     * The number in the international E.164 format, for example `+15550101001`.
     * `null` if the booking is not a Phone Call or has no number.
     * The number is returned wherever the appointment is returned, like the meeting link of a virtual appointment.
     *
     * @var string|null
     */
    public ?string $text_phone = null;

    /**
     * Title of the appointment.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    /**
     * User for whom this appointment was booked.
     *
     * @var string|null
     */
    public ?string $uid_appointment = null;

    /**
     * User who made the booking.
     *
     *
     * Returned only to staff with the privilege to view the appointment.
     * `null` for every other user, or when the booking has no author (a booking of the system or an import).
     *
     * @var string|null
     */
    public ?string $uid_book = null;

    /**
     * Staff member who conducts this appointment.
     *
     * @var string|null
     */
    public ?string $uid_staff = null;

    /**
     * The absolute URL of the profile of the staff member named in `text_cancel_name`, for example
     * `https://example.com/rs/staff-edit.html?uid_staff=12345`.
     *
     * An empty string if `text_cancel_name` is not the name of an active staff member of the business, if the
     * appointment is not marked as cancelled (early or late) or as a no-show, and if the current user has no staff
     * access to the appointment (a client who reads their own appointment).
     *
     * @var string|null
     */
    public ?string $url_cancel_staff = null;

    public function __construct(array $data)
    {
        $this->a_next = isset($data['a_next']) ? new InfoGetResponseNext((array)$data['a_next']) : null;
        $this->a_previous = isset($data['a_previous']) ? new InfoGetResponsePrevious((array)$data['a_previous']) : null;
        $this->a_question = isset($data['a_question']) ? array_map(static fn ($item) => new InfoGetResponseQuestion((array)$item), (array)$data['a_question']) : null;
        $this->a_repeat = isset($data['a_repeat']) ? new InfoGetResponseRepeat((array)$data['a_repeat']) : null;
        $this->a_request_answer = isset($data['a_request_answer']) ? new InfoGetResponseRequestAnswer((array)$data['a_request_answer']) : null;
        $this->a_resource = isset($data['a_resource']) ? array_map(static fn ($item) => new InfoGetResponseResource((array)$item), (array)$data['a_resource']) : null;
        $this->a_shop_product_option = isset($data['a_shop_product_option']) ? array_map(static fn ($item) => new InfoGetResponseShopProductOption((array)$item), (array)$data['a_shop_product_option']) : null;
        $this->a_uid_staff_list = isset($data['a_uid_staff_list']) ? (array)$data['a_uid_staff_list'] : null;
        $this->a_visit_note = isset($data['a_visit_note']) ? new InfoGetResponseVisitNote((array)$data['a_visit_note']) : null;
        $this->dt_date_local = isset($data['dt_date_local']) ? (string)$data['dt_date_local'] : null;
        $this->dtu_book = isset($data['dtu_book']) ? (string)$data['dtu_book'] : null;
        $this->dtu_cancel = isset($data['dtu_cancel']) ? (string)$data['dtu_cancel'] : null;
        $this->i_color_background = isset($data['i_color_background']) ? (int)$data['i_color_background'] : null;
        $this->i_color_border = isset($data['i_color_border']) ? (int)$data['i_color_border'] : null;
        $this->i_duration = isset($data['i_duration']) ? (int)$data['i_duration'] : null;
        $this->i_index = isset($data['i_index']) ? (int)$data['i_index'] : null;
        $this->id_appointment_pay = isset($data['id_appointment_pay']) ? (int)$data['id_appointment_pay'] : null;
        $this->id_virtual_provider = isset($data['id_virtual_provider']) ? (int)$data['id_virtual_provider'] : null;
        $this->is_cancel_staff = isset($data['is_cancel_staff']) ? (bool)$data['is_cancel_staff'] : null;
        $this->is_phone_call = isset($data['is_phone_call']) ? (bool)$data['is_phone_call'] : null;
        $this->is_virtual = isset($data['is_virtual']) ? (bool)$data['is_virtual'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->k_login_promotion = isset($data['k_login_promotion']) ? (string)$data['k_login_promotion'] : null;
        $this->k_resource = isset($data['k_resource']) ? (string)$data['k_resource'] : null;
        $this->k_resource_type = isset($data['k_resource_type']) ? (string)$data['k_resource_type'] : null;
        $this->k_service = isset($data['k_service']) ? (string)$data['k_service'] : null;
        $this->k_service_category = isset($data['k_service_category']) ? (string)$data['k_service_category'] : null;
        $this->k_session_pass = isset($data['k_session_pass']) ? (string)$data['k_session_pass'] : null;
        $this->k_staff = isset($data['k_staff']) ? (string)$data['k_staff'] : null;
        $this->text_book_by = isset($data['text_book_by']) ? (string)$data['text_book_by'] : null;
        $this->text_cancel_name = isset($data['text_cancel_name']) ? (string)$data['text_cancel_name'] : null;
        $this->text_cancel_reason = isset($data['text_cancel_reason']) ? (string)$data['text_cancel_reason'] : null;
        $this->text_phone = isset($data['text_phone']) ? (string)$data['text_phone'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
        $this->uid_appointment = isset($data['uid_appointment']) ? (string)$data['uid_appointment'] : null;
        $this->uid_book = isset($data['uid_book']) ? (string)$data['uid_book'] : null;
        $this->uid_staff = isset($data['uid_staff']) ? (string)$data['uid_staff'] : null;
        $this->url_cancel_staff = isset($data['url_cancel_staff']) ? (string)$data['url_cancel_staff'] : null;
    }
}
