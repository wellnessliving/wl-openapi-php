<?php

namespace WlSdk\Wl\Classes\StaffNote;

/**
 * Places a staff note shown for a class session can come from.
 *
 * Last used ID: 4.
 *
 * Values:
 * - 4 (`CLASS_DEFAULT`): The default note of the class, shown by every session of the class that has no other note.
 * - 1 (`NONE`): There is no note to show.
 * - 3 (`SCHEDULE`): The note of the schedule of the session, shown by every session of the schedule that has no note
 * of its own.
 * - 2 (`SESSION`): The note of the session itself, even an empty one.
 */
class StaffNoteLayerEnum
{
    /** The default note of the class, shown by every session of the class that has no other note. */
    public const CLASS_DEFAULT = 4;

    /** There is no note to show. */
    public const NONE = 1;

    /** The note of the schedule of the session, shown by every session of the schedule that has no note of its own. */
    public const SCHEDULE = 3;

    /** The note of the session itself, even an empty one. */
    public const SESSION = 2;
}
