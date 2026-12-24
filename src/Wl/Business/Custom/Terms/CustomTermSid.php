<?php

namespace WlSdk\Wl\Business\Custom\Terms;

/**
 * Term slots available on the Custom Terms settings page.
 *
 * Last used ID: 13.
 *
 * Values:
 * - 2 (`APPOINTMENT`): Appointment.
 * - 5 (`BUSINESS`): Business.
 * - 3 (`CLASS_TERM`): Class.
 * - 4 (`CLIENT`): Client.
 * - 6 (`DROP_IN`): Drop-in.
 * - 10 (`ENROLL_BUTTON`): The button that books or enrolls in an event: "Enroll now" in the words of WellnessLiving.
 * - 9 (`EVENT`): Event.
 * - 11 (`GYM_VISIT`): Gym visit.
 * - 8 (`INSTRUCTOR`): The staff member who leads a class or an event.
 * - 12 (`LEVEL`): Level: the step of a rank system, such as a belt.
 *
 *   A text that the terms are put into names it "belt" or "rank", never "level": the rules look for these words.
 * - 7 (`PURCHASE_OPTION`): Purchase Option.
 * - 13 (`SESSION_PASS`): Session pass.
 * - 1 (`STAFF`): Staff.
 */
class CustomTermSid
{
    /** Appointment. */
    public const APPOINTMENT = 2;

    /** Business. */
    public const BUSINESS = 5;

    /** Class. */
    public const CLASS_TERM = 3;

    /** Client. */
    public const CLIENT = 4;

    /** Drop-in. */
    public const DROP_IN = 6;

    /** The button that books or enrolls in an event: "Enroll now" in the words of WellnessLiving. */
    public const ENROLL_BUTTON = 10;

    /** Event. */
    public const EVENT = 9;

    /** Gym visit. */
    public const GYM_VISIT = 11;

    /** The staff member who leads a class or an event. */
    public const INSTRUCTOR = 8;

    /** Level: the step of a rank system, such as a belt. */
    public const LEVEL = 12;

    /** Purchase Option. */
    public const PURCHASE_OPTION = 7;

    /** Session pass. */
    public const SESSION_PASS = 13;

    /** Staff. */
    public const STAFF = 1;
}
