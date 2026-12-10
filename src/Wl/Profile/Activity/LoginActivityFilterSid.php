<?php

namespace WlSdk\Wl\Profile\Activity;

/**
 * Manages identifiers of user activity filter.
 *
 * Last ID: 20.
 *
 * Values:
 * - 2 (`APPOINTMENT_BOOKINGS`): Filter visible bookings appointments
 * - 3 (`APPOINTMENT_CANCELLATIONS`): Filter visible cancellations appointments logs
 * - 4 (`APPOINTMENTS_ATTENDED`): Filter visible attended appointments
 * - 8 (`CLASS_BOOKINGS`): Filter visible bookings classes logs
 * - 9 (`CLASS_CANCELLATIONS`): Filter visible cancellations classes logs
 * - 10 (`CLASSES_ATTENDED`): Filter visible attended classes logs
 * - 17 (`CLIENT_REFERRALS`): Filter visible client referrals logs
 * - 5 (`EVENT_BOOKINGS`): Filter visible bookings events logs
 * - 6 (`EVENT_CANCELLATIONS`): Filter visible cancellations events logs
 * - 7 (`EVENTS_ATTENDED`): Filter visible attended events logs
 * - 13 (`GIFT_CARD_TRANSFERS`): Filter visible gift card transfers logs
 * - 20 (`GUEST_PASSES`): Filter visible guest pass logs: sent, revoked, redeemed and expired invitations (WL-94137).
 *
 *   The purchase of a guest pass purchase option is not here: it is under {@link
 * \WlSdk\Wl\Profile\Activity\LoginActivityFilterSid}.
 * - 11 (`GYM_VISIT_ATTENDED`): Filter visible gym visit attended logs
 * - 19 (`LEAD_STAGE_CHANGES`): Filter visible lead stage change logs.
 * - 14 (`PURCHASE_OPTIONS_TRANSFERS`): Filter visible purchase options transfers logs
 * - 12 (`PURCHASES`): Filter visible purchases logs
 * - 1 (`REGISTRATION`): Filter visible all registrations logs
 * - 18 (`REVIEWS`): Filter visible all reviews logs
 * - 16 (`REWARDS`): Filter visible all rewards logs
 * - 15 (`SOCIAL_CONNECTIONS`): Filter visible all activity with social nets logs
 */
class LoginActivityFilterSid
{
    /** Filter visible bookings appointments */
    public const APPOINTMENT_BOOKINGS = 2;

    /** Filter visible cancellations appointments logs */
    public const APPOINTMENT_CANCELLATIONS = 3;

    /** Filter visible attended appointments */
    public const APPOINTMENTS_ATTENDED = 4;

    /** Filter visible bookings classes logs */
    public const CLASS_BOOKINGS = 8;

    /** Filter visible cancellations classes logs */
    public const CLASS_CANCELLATIONS = 9;

    /** Filter visible attended classes logs */
    public const CLASSES_ATTENDED = 10;

    /** Filter visible client referrals logs */
    public const CLIENT_REFERRALS = 17;

    /** Filter visible bookings events logs */
    public const EVENT_BOOKINGS = 5;

    /** Filter visible cancellations events logs */
    public const EVENT_CANCELLATIONS = 6;

    /** Filter visible attended events logs */
    public const EVENTS_ATTENDED = 7;

    /** Filter visible gift card transfers logs */
    public const GIFT_CARD_TRANSFERS = 13;

    /** Filter visible guest pass logs: sent, revoked, redeemed and expired invitations (WL-94137). */
    public const GUEST_PASSES = 20;

    /** Filter visible gym visit attended logs */
    public const GYM_VISIT_ATTENDED = 11;

    /** Filter visible lead stage change logs. */
    public const LEAD_STAGE_CHANGES = 19;

    /** Filter visible purchase options transfers logs */
    public const PURCHASE_OPTIONS_TRANSFERS = 14;

    /** Filter visible purchases logs */
    public const PURCHASES = 12;

    /** Filter visible all registrations logs */
    public const REGISTRATION = 1;

    /** Filter visible all reviews logs */
    public const REVIEWS = 18;

    /** Filter visible all rewards logs */
    public const REWARDS = 16;

    /** Filter visible all activity with social nets logs */
    public const SOCIAL_CONNECTIONS = 15;
}
