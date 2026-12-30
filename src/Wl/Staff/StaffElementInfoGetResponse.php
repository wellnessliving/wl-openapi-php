<?php

namespace WlSdk\Wl\Staff;

/**
 * Response from GET
 */
class StaffElementInfoGetResponse
{
    /**
     * The keys of the locations whose classes are in the class attendance report email.
     *
     *
     * Empty if the report is not sent, or if it is sent for all locations
     * ({@link \WlSdk\Wl\Staff\StaffElementInfoGetResponse::$is_attendance_location_all}) or only for the own
     * classes of the staff member
     * ({@link \WlSdk\Wl\Staff\StaffElementInfoGetResponse::$is_attendance_own}).
     *
     * @var string[]|null
     */
    public ?array $a_attendance_location = null;

    /**
     * The sorted keys of the locations of the business where the staff member works. Removed locations are left
     * out.
     *
     * @var string[]|null
     */
    public ?array $a_location = null;

    /**
     * The employment end date, local in the business, for example `2026-12-31`.
     *
     * `null` if the staff member is employed.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * The employment start date, local in the business, for example `2026-01-01`.
     *
     * `null` if the start date is not set.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * The gender of the staff member. One of {@link \WlSdk\AGenderSid} constants.
     *
     * `null` if the gender is not set.
     *
     * @var int|null
     * @see \WlSdk\AGenderSid
     */
    public ?int $id_gender = null;

    /**
     * The system role of the staff member in the business. One of {@link \WlSdk\RsPrivilegeRoleSid} constants.
     *
     * `null` if the staff member has no role, or has a role of the business made from no system role.
     *
     * @var int|null
     * @see \WlSdk\RsPrivilegeRoleSid
     */
    public ?int $id_role = null;

    /**
     * Whether the staff member conducts appointments in the business.
     *
     * @var bool|null
     */
    public ?bool $is_appointment = null;

    /**
     * Whether the class attendance report email covers the classes of all locations of the business.
     *
     * `true` if the report is not sent.
     *
     * @var bool|null
     */
    public ?bool $is_attendance_location_all = null;

    /**
     * Whether the class attendance report email is sent to the staff member in the business.
     *
     * @var bool|null
     */
    public ?bool $is_attendance_mail = null;

    /**
     * Whether the class attendance report email is about the classes of the next day. `false` if it is about the
     * classes of the day when it is sent.
     *
     * @var bool|null
     */
    public ?bool $is_attendance_next = null;

    /**
     * Whether the class attendance report email covers only the classes that the staff member conducts.
     *
     * @var bool|null
     */
    public ?bool $is_attendance_own = null;

    /**
     * Whether the staff member gets an email when a client books a session.
     *
     * The setting is the same in all businesses of the staff member.
     *
     * @var bool|null
     */
    public ?bool $is_book_mail = null;

    /**
     * Whether the booking email is sent only for the sessions that the staff member conducts.
     *
     * The setting is the same in all businesses of the staff member.
     *
     * @var bool|null
     */
    public ?bool $is_book_own = null;

    /**
     * Whether the staff member gets an email when a client cancels a session.
     *
     * The setting is the same in all businesses of the staff member.
     *
     * @var bool|null
     */
    public ?bool $is_cancel_mail = null;

    /**
     * Whether the cancellation email is sent only for the sessions that the staff member conducts.
     *
     * The setting is the same in all businesses of the staff member.
     *
     * @var bool|null
     */
    public ?bool $is_cancel_own = null;

    /**
     * Whether the staff member conducts classes in the business.
     *
     * @var bool|null
     */
    public ?bool $is_class = null;

    /**
     * Whether the staff member is currently employed: the employment end date is not set.
     *
     * @var bool|null
     */
    public ?bool $is_employ = null;

    /**
     * Whether the staff member conducts events in the business.
     *
     * @var bool|null
     */
    public ?bool $is_event = null;

    /**
     * Whether the staff member is shown on the directory site of the business.
     *
     * @var bool|null
     */
    public ?bool $is_microsite = null;

    /**
     * Whether the staff member has own settings of the notification emails.
     *
     * The setting is the same in all businesses of the staff member.
     *
     * @var bool|null
     */
    public ?bool $is_notification_custom = null;

    /**
     * Whether the staff member gets an email when a client leaves a review.
     *
     * The setting is the same in all businesses of the staff member.
     *
     * @var bool|null
     */
    public ?bool $is_review_mail = null;

    /**
     * Whether the staff member gets an email about a sale.
     *
     * The setting is the same in all businesses of the staff member.
     *
     * @var bool|null
     */
    public ?bool $is_sale_mail = null;

    /**
     * Whether the staff member can sign in.
     *
     * @var bool|null
     */
    public ?bool $is_uid = null;

    /**
     * The key of the role of the business that the staff member has.
     *
     *
     * `null` if the staff member has no role of the business.
     *
     * @var string|null
     */
    public ?string $k_business_role = null;

    /**
     * The key of the city.
     *
     *
     * `null` if the city is not set.
     *
     * @var string|null
     */
    public ?string $k_city = null;

    /**
     * The key of the home location.
     *
     *
     * `null` if the home location is not set.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * The address.
     *
     * @var string|null
     */
    public ?string $text_address = null;

    /**
     * The biography.
     *
     * @var string|null
     */
    public ?string $text_biography = null;

    /**
     * The title of a city that is not in the list of the cities.
     *
     * `null` if {@link \WlSdk\Wl\Staff\StaffElementInfoGetResponse::$k_city} is set or the title is empty.
     *
     * @var string|null
     */
    public ?string $text_city = null;

    /**
     * The email of the staff member.
     *
     * `null` if the staff member has no email.
     *
     * @var string|null
     */
    public ?string $text_email = null;

    /**
     * The first name.
     *
     * @var string|null
     */
    public ?string $text_first_name = null;

    /**
     * The last name.
     *
     * @var string|null
     */
    public ?string $text_last_name = null;

    /**
     * The home phone.
     *
     * @var string|null
     */
    public ?string $text_phone_home = null;

    /**
     * The cell phone.
     *
     * @var string|null
     */
    public ?string $text_phone_mobile = null;

    /**
     * The job title.
     *
     * @var string|null
     */
    public ?string $text_position = null;

    /**
     * The postal code.
     *
     * @var string|null
     */
    public ?string $text_postal = null;

    /**
     * The time of the day when the class attendance report email is sent, local in the business, in the form
     * `HH:MM:SS`, for example `18:30:00`.
     *
     * `null` if the report is not sent.
     *
     * @var string|null
     */
    public ?string $tl_attendance = null;

    public function __construct(array $data)
    {
        $this->a_attendance_location = isset($data['a_attendance_location']) ? (array)$data['a_attendance_location'] : null;
        $this->a_location = isset($data['a_location']) ? (array)$data['a_location'] : null;
        $this->dl_end = isset($data['dl_end']) ? (string)$data['dl_end'] : null;
        $this->dl_start = isset($data['dl_start']) ? (string)$data['dl_start'] : null;
        $this->id_gender = isset($data['id_gender']) ? (int)$data['id_gender'] : null;
        $this->id_role = isset($data['id_role']) ? (int)$data['id_role'] : null;
        $this->is_appointment = isset($data['is_appointment']) ? (bool)$data['is_appointment'] : null;
        $this->is_attendance_location_all = isset($data['is_attendance_location_all']) ? (bool)$data['is_attendance_location_all'] : null;
        $this->is_attendance_mail = isset($data['is_attendance_mail']) ? (bool)$data['is_attendance_mail'] : null;
        $this->is_attendance_next = isset($data['is_attendance_next']) ? (bool)$data['is_attendance_next'] : null;
        $this->is_attendance_own = isset($data['is_attendance_own']) ? (bool)$data['is_attendance_own'] : null;
        $this->is_book_mail = isset($data['is_book_mail']) ? (bool)$data['is_book_mail'] : null;
        $this->is_book_own = isset($data['is_book_own']) ? (bool)$data['is_book_own'] : null;
        $this->is_cancel_mail = isset($data['is_cancel_mail']) ? (bool)$data['is_cancel_mail'] : null;
        $this->is_cancel_own = isset($data['is_cancel_own']) ? (bool)$data['is_cancel_own'] : null;
        $this->is_class = isset($data['is_class']) ? (bool)$data['is_class'] : null;
        $this->is_employ = isset($data['is_employ']) ? (bool)$data['is_employ'] : null;
        $this->is_event = isset($data['is_event']) ? (bool)$data['is_event'] : null;
        $this->is_microsite = isset($data['is_microsite']) ? (bool)$data['is_microsite'] : null;
        $this->is_notification_custom = isset($data['is_notification_custom']) ? (bool)$data['is_notification_custom'] : null;
        $this->is_review_mail = isset($data['is_review_mail']) ? (bool)$data['is_review_mail'] : null;
        $this->is_sale_mail = isset($data['is_sale_mail']) ? (bool)$data['is_sale_mail'] : null;
        $this->is_uid = isset($data['is_uid']) ? (bool)$data['is_uid'] : null;
        $this->k_business_role = isset($data['k_business_role']) ? (string)$data['k_business_role'] : null;
        $this->k_city = isset($data['k_city']) ? (string)$data['k_city'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->text_address = isset($data['text_address']) ? (string)$data['text_address'] : null;
        $this->text_biography = isset($data['text_biography']) ? (string)$data['text_biography'] : null;
        $this->text_city = isset($data['text_city']) ? (string)$data['text_city'] : null;
        $this->text_email = isset($data['text_email']) ? (string)$data['text_email'] : null;
        $this->text_first_name = isset($data['text_first_name']) ? (string)$data['text_first_name'] : null;
        $this->text_last_name = isset($data['text_last_name']) ? (string)$data['text_last_name'] : null;
        $this->text_phone_home = isset($data['text_phone_home']) ? (string)$data['text_phone_home'] : null;
        $this->text_phone_mobile = isset($data['text_phone_mobile']) ? (string)$data['text_phone_mobile'] : null;
        $this->text_position = isset($data['text_position']) ? (string)$data['text_position'] : null;
        $this->text_postal = isset($data['text_postal']) ? (string)$data['text_postal'] : null;
        $this->tl_attendance = isset($data['tl_attendance']) ? (string)$data['tl_attendance'] : null;
    }
}
