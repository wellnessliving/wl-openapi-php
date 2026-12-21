<?php

namespace WlSdk\Wl\Schedule\Page;

/**
 * Response from GET
 */
class PageElementGetResponse
{
    /**
     * Additional visit information about this appointment. Empty array if it's not an appointment.
     *
     * @var PageElementGetResponseAppointmentVisitInfo|null
     */
    public ?PageElementGetResponseAppointmentVisitInfo $a_appointment_visit_info = null;

    /**
     * List of assets: .
     *
     * @var PageElementGetResponseAsset[]|null
     */
    public ?array $a_asset = null;

    /**
     * Class data:
     *
     * `null` if it isn't class visit.
     *
     * @var PageElementGetResponseClassInfo|null
     */
    public ?PageElementGetResponseClassInfo $a_class_info = null;

    /**
     * Resource image data.
     *
     * `null` for all services except resources.
     *
     * @var PageElementGetResponseResourceImage|null
     */
    public ?PageElementGetResponseResourceImage $a_resource_image = null;

    /**
     * A list of staff members involved in the visit.
     *
     * For an appointment of several staff members, the main staff member comes first, then the others in their
     * order.
     *
     * Each element is an array with the following elements:
     *
     * @var PageElementGetResponseStaff[]|null
     */
    public ?array $a_staff = null;

    /**
     * The latest date and time for when the visit can be canceled without penalty.
     *
     * @var string|null
     */
    public ?string $dt_cancel = null;

    /**
     * The date and time of the visit in UTC.
     *
     * @var string|null
     */
    public ?string $dt_date_global = null;

    /**
     * The date and time of the visit in the local time zone.
     *
     * @var string|null
     */
    public ?string $dt_date_local = null;

    /**
     * Session date/time in timezone of the location where it takes place.
     *
     * @var string|null
     */
    public ?string $dtl_location = null;

    /**
     * The description of the service.
     *
     * @var string|null
     */
    public ?string $html_description = null;

    /**
     * The special instructions for the service.
     *
     * @var string|null
     */
    public ?string $html_special = null;

    /**
     * Capacity of the service.
     * `null` indicates that the capacity is not set.
     *
     * @var int|null
     */
    public ?int $i_capacity = null;

    /**
     * The scheduled duration of the visit.
     * `0` means that session duration is hidden.
     *
     * @var int|null
     */
    public ?int $i_duration = null;

    /**
     * Estimated place of reservation on the waiting list.
     *
     * @var int|null
     */
    public ?int $i_wait_spot = null;

    /**
     * The note type ID. This will be set to `null` if notes aren't allowed.
     * This is one of the {@link \WlSdk\Wl\Visit\Note\Sid\NoteSid} constants.
     *
     * This will be `null` if notes aren't allowed.
     *
     * @var int|null
     * @see \WlSdk\Wl\Visit\Note\Sid\NoteSid
     */
    public ?int $id_note = null;

    /**
     * The virtual provider ID. One of the {@link \WlSdk\Wl\Virtual\VirtualProviderSid} constants.
     *
     * This will be `null` for non-virtual services.
     *
     * @var int|null
     * @see \WlSdk\Wl\Virtual\VirtualProviderSid
     */
    public ?int $id_virtual_provider = null;

    /**
     * The visit type ID. One of the {@link \WlSdk\Wl\Visit\VisitSid} constants.
     *
     * This will be `null` if not loaded yet.
     *
     * @var int|null
     * @see \WlSdk\Wl\Visit\VisitSid
     */
    public ?int $id_visit = null;

    /**
     * If `true`, then this visit is ready to be checked in. If `false`, then this visit can't be checked in.
     *
     * @var bool|null
     */
    public ?bool $is_checkin = null;

    /**
     * This will be `true` if clients can cancel the session. Otherwise, this will be `false`.
     *
     * An appointment of a service bundle is cancelled by the policy of the bundle, and only the first appointment
     * of the
     * bundle can be cancelled: it cancels the whole bundle (WL-97068).
     *
     * @var bool|null
     */
    public ?bool $is_enable_client_cancel = null;

    /**
     * If `true`, then this visit is a part of a larger event. If `false`, then this visit is an individual
     * session.
     *
     * @var bool|null
     */
    public ?bool $is_event = null;

    /**
     * `true` - service is in progress; `false` - otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_in_progress = null;

    /**
     * `true` if the visit has been paid for (via a purchase option, session pass, or single purchase).
     * `false` if the visit is unpaid.
     *
     * @var bool|null
     */
    public ?bool $is_paid = null;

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
     * `true` - service is virtual; `false` - otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_virtual = null;

    /**
     * The appointment key.
     * This will be set only if the visit is an appointment.
     *
     * If the visit is a class or event, this will be `null`.
     *
     * @var string|null
     */
    public ?string $k_appointment = null;

    /**
     * Key of the booking of the service bundle this appointment belongs to. Empty string if the appointment
     * belongs to no
     * bundle, or to a bundle that was broken.
     *
     * @var string|null
     */
    public ?string $k_appointment_bundle = null;

    /**
     * The class key. This will be set only if the visit is a class or an event.
     * If the visit is an appointment, this will be `null`.
     *
     * @var string|null
     */
    public ?string $k_class = null;

    /**
     * The class period key. This will be set only if the visit is a class or an event.
     *
     * If the visit is an appointment, this will be `null`.
     *
     * @var string|null
     */
    public ?string $k_class_period = null;

    /**
     * The location key.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * Resource key.
     *
     * @var string|null
     */
    public ?string $k_resource = null;

    /**
     * Session key.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    /**
     * The name of class or service.
     *
     * @var string|null
     */
    public ?string $s_title = null;

    /**
     * Name of the service bundle this appointment belongs to. Empty string if `k_appointment_bundle` is empty.
     *
     * @var string|null
     */
    public ?string $text_bundle = null;

    /**
     * Location title. If the visit is assigned a resource whose category is {@link
     * \WlSdk\Wl\Resource\ResourceCategoryEnum},
     * this is that resource's title instead of the actual location's title.
     *
     * @var string|null
     */
    public ?string $text_location = null;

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
     * Room where session takes place.
     *
     * @var string|null
     */
    public ?string $text_room = null;

    /**
     * Timezone abbreviation.
     *
     * @var string|null
     */
    public ?string $text_timezone = null;

    /**
     * The user key.
     *
     * @var string|null
     */
    public ?string $uid = null;

    /**
     * URL of the image representing the service or resource.
     *
     * @var string|null
     */
    public ?string $url_image = null;

    /**
     * Url to wait page is the beginning of an online service.
     *
     * @var string|null
     */
    public ?string $url_virtual_join = null;

    public function __construct(array $data)
    {
        $this->a_appointment_visit_info = isset($data['a_appointment_visit_info']) ? new PageElementGetResponseAppointmentVisitInfo((array)$data['a_appointment_visit_info']) : null;
        $this->a_asset = isset($data['a_asset']) ? array_map(static fn ($item) => new PageElementGetResponseAsset((array)$item), (array)$data['a_asset']) : null;
        $this->a_class_info = isset($data['a_class_info']) ? new PageElementGetResponseClassInfo((array)$data['a_class_info']) : null;
        $this->a_resource_image = isset($data['a_resource_image']) ? new PageElementGetResponseResourceImage((array)$data['a_resource_image']) : null;
        $this->a_staff = isset($data['a_staff']) ? array_map(static fn ($item) => new PageElementGetResponseStaff((array)$item), (array)$data['a_staff']) : null;
        $this->dt_cancel = isset($data['dt_cancel']) ? (string)$data['dt_cancel'] : null;
        $this->dt_date_global = isset($data['dt_date_global']) ? (string)$data['dt_date_global'] : null;
        $this->dt_date_local = isset($data['dt_date_local']) ? (string)$data['dt_date_local'] : null;
        $this->dtl_location = isset($data['dtl_location']) ? (string)$data['dtl_location'] : null;
        $this->html_description = isset($data['html_description']) ? (string)$data['html_description'] : null;
        $this->html_special = isset($data['html_special']) ? (string)$data['html_special'] : null;
        $this->i_capacity = isset($data['i_capacity']) ? (int)$data['i_capacity'] : null;
        $this->i_duration = isset($data['i_duration']) ? (int)$data['i_duration'] : null;
        $this->i_wait_spot = isset($data['i_wait_spot']) ? (int)$data['i_wait_spot'] : null;
        $this->id_note = isset($data['id_note']) ? (int)$data['id_note'] : null;
        $this->id_virtual_provider = isset($data['id_virtual_provider']) ? (int)$data['id_virtual_provider'] : null;
        $this->id_visit = isset($data['id_visit']) ? (int)$data['id_visit'] : null;
        $this->is_checkin = isset($data['is_checkin']) ? (bool)$data['is_checkin'] : null;
        $this->is_enable_client_cancel = isset($data['is_enable_client_cancel']) ? (bool)$data['is_enable_client_cancel'] : null;
        $this->is_event = isset($data['is_event']) ? (bool)$data['is_event'] : null;
        $this->is_in_progress = isset($data['is_in_progress']) ? (bool)$data['is_in_progress'] : null;
        $this->is_paid = isset($data['is_paid']) ? (bool)$data['is_paid'] : null;
        $this->is_phone_call = isset($data['is_phone_call']) ? (bool)$data['is_phone_call'] : null;
        $this->is_virtual = isset($data['is_virtual']) ? (bool)$data['is_virtual'] : null;
        $this->k_appointment = isset($data['k_appointment']) ? (string)$data['k_appointment'] : null;
        $this->k_appointment_bundle = isset($data['k_appointment_bundle']) ? (string)$data['k_appointment_bundle'] : null;
        $this->k_class = isset($data['k_class']) ? (string)$data['k_class'] : null;
        $this->k_class_period = isset($data['k_class_period']) ? (string)$data['k_class_period'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->k_resource = isset($data['k_resource']) ? (string)$data['k_resource'] : null;
        $this->k_service = isset($data['k_service']) ? (string)$data['k_service'] : null;
        $this->s_title = isset($data['s_title']) ? (string)$data['s_title'] : null;
        $this->text_bundle = isset($data['text_bundle']) ? (string)$data['text_bundle'] : null;
        $this->text_location = isset($data['text_location']) ? (string)$data['text_location'] : null;
        $this->text_phone = isset($data['text_phone']) ? (string)$data['text_phone'] : null;
        $this->text_room = isset($data['text_room']) ? (string)$data['text_room'] : null;
        $this->text_timezone = isset($data['text_timezone']) ? (string)$data['text_timezone'] : null;
        $this->uid = isset($data['uid']) ? (string)$data['uid'] : null;
        $this->url_image = isset($data['url_image']) ? (string)$data['url_image'] : null;
        $this->url_virtual_join = isset($data['url_virtual_join']) ? (string)$data['url_virtual_join'] : null;
    }
}
