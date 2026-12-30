<?php

namespace WlSdk\Wl\Staff;

class StaffElement79PostRequest
{
    /**
     * The key of the staff member resolved and used internally by this API.
     *
     * This property is populated from {@link \WlSdk\Wl\Staff\StaffElementPostResponse::$uid_staff} in `post()` and
     * returned in API result for compatibility.
     *
     * Deprecated: returned only for a limited list of applications to keep backward compatibility, the others get
     * `null`. Use {@link \WlSdk\Wl\Staff\StaffElementPostResponse::$uid_staff} instead.
     *
     * Passing `k_staff` in request payload is not supported and causes an error.
     *
     * @var string|null
     */
    public ?string $k_staff = null;

    /**
     * The keys of the locations of the business whose classes are in the class attendance report email.
     *
     *
     * Not used when the report covers all locations ({@link \WlSdk\Wl\Staff\StaffElement}) or only
     * the own classes of the staff member ({@link \WlSdk\Wl\Staff\StaffElement}). Otherwise at least one
     * location is required while the report is sent.
     *
     * `null` means to not change the current value of the field. A new staff member has no locations then.
     *
     * @var string[]|null
     */
    public ?array $a_attendance_location = null;

    /**
     * The list of locations where the staff member works.
     *
     * `null` means to not change the current value of the field.
     *
     * Unlike {@link \WlSdk\Wl\Staff\StaffElement}, a new staff member added by a user who is limited to their own
     * locations needs
     * at least one location where that user works in this list: the request is refused otherwise. In a business
     * with
     * one location, and for a user who may work in every location, who works in no location, or who may not edit
     * locations, the list is not checked.
     *
     * @var string[]|null
     */
    public ?array $a_location = null;

    /**
     * Employment end date.
     *
     * `null` means to not change the current value of the field.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * Employment start date.
     *
     * `null` means to not change the current value of the field.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * Gender of staff member. One of {@link \WlSdk\AGenderSid} constants.
     *
     * `null` means to not change the current value of the field or set gender by default for new staff.
     *
     * @var int|null
     * @see \WlSdk\AGenderSid
     */
    public ?int $id_gender = null;

    /**
     * ID of the default system role. One of {@link \WlSdk\RsPrivilegeRoleSid}.
     *
     * `null` means to not change the current value of the field.
     *
     * @var int|null
     * @see \WlSdk\RsPrivilegeRoleSid
     */
    public ?int $id_role = null;

    /**
     * Whether the staff member is active in the business.
     *
     * `false` deactivates the staff member in the business, the same way as the profile page of the staff member
     * does:
     * this is how a staff member is removed from the business. The end date of the employment becomes today,
     * unless
     * {@link \WlSdk\Wl\Staff\StaffElement} or the saved end date names a date. Unless the staff member is active
     * in another
     * business, the staff member is also removed from the videos of the business. The deactivation is refused
     * while the
     * staff member has upcoming events, classes, bookings of the classes or appointments in the business.
     *
     * `true` activates an inactive staff member again. The end date of the employment is cleared, whatever
     * {@link \WlSdk\Wl\Staff\StaffElement} is. The activation is refused when the plan of the business allows no
     * more
     * staff members.
     *
     * A change of the state is refused while the staff members of the business are imported. A refused change
     * saves
     * nothing of the request. A new staff member is always active, so `false` is refused when a staff member is
     * created. A value equal to the current state changes nothing.
     *
     * `null` means to not change the current value of the field.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * Whether the staff member conducts appointments.
     *
     * `false` also removes the appointment types of the staff member in the business: their pay rates for these
     * appointment types, and these appointment types in the working hours of the staff member. The removed
     * appointment types are returned in {@link \WlSdk\Wl\Staff\StaffElementPostResponse::$a_service_remove}.
     *
     * If `null`, the current value of the field shouldn't be changed. A new staff member does not conduct
     * appointments then.
     *
     * @var bool|null
     */
    public ?bool $is_appointment = null;

    /**
     * Whether the class attendance report email covers the classes of all locations of the business.
     *
     * `false` limits the report to {@link \WlSdk\Wl\Staff\StaffElement}.
     *
     * `null` means to not change the current value of the field. A new staff member has `true` then.
     *
     * @var bool|null
     */
    public ?bool $is_attendance_location_all = null;

    /**
     * Whether the class attendance report email is sent to the staff member in the business.
     *
     * `true` requires the time {@link \WlSdk\Wl\Staff\StaffElement}, sent now or stored before. `false` removes
     * the report of the business; the other fields of the report are not stored then.
     *
     * `null` means to not change the current value of the field. A new staff member gets no report then.
     *
     * @var bool|null
     */
    public ?bool $is_attendance_mail = null;

    /**
     * Whether the class attendance report email is about the classes of the next day. `false` if it is about the
     * classes of the day when it is sent.
     *
     * `null` means to not change the current value of the field. A new staff member has `false` then.
     *
     * @var bool|null
     */
    public ?bool $is_attendance_next = null;

    /**
     * Whether the class attendance report email covers only the classes that the staff member conducts.
     *
     * `null` means to not change the current value of the field. A new staff member has `false` then.
     *
     * @var bool|null
     */
    public ?bool $is_attendance_own = null;

    /**
     * Whether the staff member gets an email when a client books a session.
     *
     * The setting is the same in all businesses of the staff member. A staff member who works in another business
     * too may be changed only by this staff member or by an administrator of `WellnessLiving`.
     *
     * `null` means to not change the current value of the field. A new staff member has `false` then.
     *
     * @var bool|null
     */
    public ?bool $is_book_mail = null;

    /**
     * Whether the booking email is sent only for the sessions that the staff member conducts.
     *
     * The setting is the same in all businesses of the staff member. A staff member who works in another business
     * too may be changed only by this staff member or by an administrator of `WellnessLiving`.
     *
     * `null` means to not change the current value of the field. A new staff member has `false` then.
     *
     * @var bool|null
     */
    public ?bool $is_book_own = null;

    /**
     * Whether the staff member gets an email when a client cancels a session.
     *
     * The setting is the same in all businesses of the staff member. A staff member who works in another business
     * too may be changed only by this staff member or by an administrator of `WellnessLiving`.
     *
     * `null` means to not change the current value of the field. A new staff member has `false` then.
     *
     * @var bool|null
     */
    public ?bool $is_cancel_mail = null;

    /**
     * Whether the cancellation email is sent only for the sessions that the staff member conducts.
     *
     * The setting is the same in all businesses of the staff member. A staff member who works in another business
     * too may be changed only by this staff member or by an administrator of `WellnessLiving`.
     *
     * `null` means to not change the current value of the field. A new staff member has `false` then.
     *
     * @var bool|null
     */
    public ?bool $is_cancel_own = null;

    /**
     * Whether the staff member conducts classes.
     *
     * `false` is refused while the staff member has upcoming classes in the business.
     *
     * If `null`, the current value of the field shouldn't be changed. A new staff member does not conduct classes
     * then.
     *
     * @var bool|null
     */
    public ?bool $is_class = null;

    /**
     * Whether the staff is currently employed.
     *
     * `null` means to not change the current value of the field.
     *
     * @var bool|null
     */
    public ?bool $is_employ = null;

    /**
     * Whether the staff member conducts events.
     *
     * `false` is refused while the staff member has upcoming events in the business.
     *
     * If `null`, the current value of the field shouldn't be changed. A new staff member does not conduct events
     * then.
     *
     * @var bool|null
     */
    public ?bool $is_event = null;

    /**
     * Determines whether the staff member be shown on the directory site of the business.
     *
     * If `null`, the current value of the field shouldn't be changed.
     *
     * @var bool|null
     */
    public ?bool $is_microsite = null;

    /**
     * Whether the staff member has own settings of the notification emails.
     *
     * The setting is the same in all businesses of the staff member. A staff member who works in another business
     * too may be changed only by this staff member or by an administrator of `WellnessLiving`.
     *
     * `null` means to not change the current value of the field. A new staff member has `false` then.
     *
     * @var bool|null
     */
    public ?bool $is_notification_custom = null;

    /**
     * Whether password set is disabled. `true` - if the email is associated to a client profile which has a
     * password set,
     * `false` - otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_password_set_disable = null;

    /**
     * Whether the staff member gets an email when a client leaves a review.
     *
     * The setting is the same in all businesses of the staff member. A staff member who works in another business
     * too may be changed only by this staff member or by an administrator of `WellnessLiving`.
     *
     * `null` means to not change the current value of the field. A new staff member has `false` then.
     *
     * @var bool|null
     */
    public ?bool $is_review_mail = null;

    /**
     * Whether the staff member gets an email about a sale.
     *
     * The setting is the same in all businesses of the staff member. A staff member who works in another business
     * too may be changed only by this staff member or by an administrator of `WellnessLiving`.
     *
     * `null` means to not change the current value of the field. A new staff member has `false` then.
     *
     * @var bool|null
     */
    public ?bool $is_sale_mail = null;

    /**
     * Whether the staff member can to sign in.
     *
     * @var bool|null
     */
    public ?bool $is_uid = true;

    /**
     * The key of the business in which the staff member is being created or edited.
     * This field is required.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Business role key.
     *
     * `null` if not set.
     *
     * @var string|null
     */
    public ?string $k_business_role = null;

    /**
     * City key.
     *
     * `null` means to not change the current value of the field.
     *
     * @var string|null
     */
    public ?string $k_city = null;

    /**
     * Home location key.
     *
     * `null` if not set.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * Address.
     *
     * `null` means to not change the current value of the field.
     *
     * @var string|null
     */
    public ?string $text_address = null;

    /**
     * Staff biography.
     *
     * `null` means to not change the current value of the field.
     *
     * @var string|null
     */
    public ?string $text_biography = null;

    /**
     * Custom city title.
     *
     * `null` means to not change the current value of the field or `k_city` is specified.
     *
     * @var string|null
     */
    public ?string $text_city = null;

    /**
     * The staff member's email address.
     * This field is required when creating a new staff member.
     *
     * If `null`, the current value of the field shouldn't be changed.
     *
     * @var string|null
     */
    public ?string $text_email = null;

    /**
     * The staff member's first name.
     * This field is required when creating a new staff member.
     *
     * If `null`, the current value of the field shouldn't be changed.
     *
     * @var string|null
     */
    public ?string $text_first_name = null;

    /**
     * The staff member's last name.
     *
     * If `null`, the current value of the field shouldn't be changed.
     *
     * @var string|null
     */
    public ?string $text_last_name = null;

    /**
     * The password.
     *
     * A sent password must be equal to {@link \WlSdk\Wl\Staff\StaffElement} and follow the password rules
     * (the length and the required characters).
     *
     * `null` if neither this field nor {@link \WlSdk\Wl\Staff\StaffElement} is sent. When a staff member
     * is created with a new email, the staff member is created without a password: a staff member who can sign in
     * ({@link \WlSdk\Wl\Staff\StaffElement}) sets the password later through the password reset. Otherwise the
     * current
     * password isn't changed.
     *
     * @var string|null
     */
    public ?string $text_password = null;

    /**
     * Confirmation of the password.
     *
     * Must be equal to {@link \WlSdk\Wl\Staff\StaffElement}.
     *
     * `null` if neither this field nor {@link \WlSdk\Wl\Staff\StaffElement} is sent. When a staff member is
     * created with a new email, the staff member is created without a password: a staff member who can sign in
     * ({@link \WlSdk\Wl\Staff\StaffElement}) sets the password later through the password reset. Otherwise the
     * current
     * password isn't changed.
     *
     * @var string|null
     */
    public ?string $text_password_confirm = null;

    /**
     * Home phone.
     *
     * `null` means to not change the current value of the field.
     *
     * @var string|null
     */
    public ?string $text_phone_home = null;

    /**
     * Cell phone.
     *
     * `null` means to not change the current value of the field of an existing staff member.
     *
     * Unlike {@link \WlSdk\Wl\Staff\StaffElement}, it is required when a staff member is added (no
     * {@link \WlSdk\Wl\Staff\StaffElement79PostResponse::$uid_staff}): the request is refused otherwise.
     *
     * @var string|null
     */
    public ?string $text_phone_mobile = null;

    /**
     * The staff member's job title.
     *
     * If `null`, the current value of the field shouldn't be changed.
     *
     * @var string|null
     */
    public ?string $text_position = null;

    /**
     * The staff member's job title.
     *
     * If `null`, the current value of the field shouldn't be changed.
     *
     * @var string|null
     */
    public ?string $text_postal = null;

    /**
     * The time of the day when the class attendance report email is sent, local in the business, in the form
     * `HH:MM:SS`, for example `18:30:00`.
     *
     * A time from `12:00:00` sends the next report on the day of the save, an earlier time on the next day.
     *
     * `null` means to not change the current value of the field.
     *
     * @var string|null
     */
    public ?string $tl_attendance = null;

    /**
     * User key of a staff member.
     *
     *
     * In the request: the staff member to update. `null` to create a new staff member.
     * In the result: the user key of the saved staff member. It is returned after every successful save, for a
     * new staff member too.
     *
     * The value of the request is normalized into {@link \WlSdk\Wl\Staff\StaffElementPostResponse::$k_staff} in
     * `post()`.
     *
     * @var string|null
     */
    public ?string $uid_staff = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_staff' => $this->k_staff,
            'a_attendance_location' => $this->a_attendance_location,
            'a_location' => $this->a_location,
            'dl_end' => $this->dl_end,
            'dl_start' => $this->dl_start,
            'id_gender' => $this->id_gender,
            'id_role' => $this->id_role,
            'is_active' => $this->is_active,
            'is_appointment' => $this->is_appointment,
            'is_attendance_location_all' => $this->is_attendance_location_all,
            'is_attendance_mail' => $this->is_attendance_mail,
            'is_attendance_next' => $this->is_attendance_next,
            'is_attendance_own' => $this->is_attendance_own,
            'is_book_mail' => $this->is_book_mail,
            'is_book_own' => $this->is_book_own,
            'is_cancel_mail' => $this->is_cancel_mail,
            'is_cancel_own' => $this->is_cancel_own,
            'is_class' => $this->is_class,
            'is_employ' => $this->is_employ,
            'is_event' => $this->is_event,
            'is_microsite' => $this->is_microsite,
            'is_notification_custom' => $this->is_notification_custom,
            'is_password_set_disable' => $this->is_password_set_disable,
            'is_review_mail' => $this->is_review_mail,
            'is_sale_mail' => $this->is_sale_mail,
            'is_uid' => $this->is_uid,
            'k_business' => $this->k_business,
            'k_business_role' => $this->k_business_role,
            'k_city' => $this->k_city,
            'k_location' => $this->k_location,
            'text_address' => $this->text_address,
            'text_biography' => $this->text_biography,
            'text_city' => $this->text_city,
            'text_email' => $this->text_email,
            'text_first_name' => $this->text_first_name,
            'text_last_name' => $this->text_last_name,
            'text_password' => $this->text_password,
            'text_password_confirm' => $this->text_password_confirm,
            'text_phone_home' => $this->text_phone_home,
            'text_phone_mobile' => $this->text_phone_mobile,
            'text_position' => $this->text_position,
            'text_postal' => $this->text_postal,
            'tl_attendance' => $this->tl_attendance,
            'uid_staff' => $this->uid_staff,
            ],
            static fn ($v) => $v !== null
        );
    }
}
