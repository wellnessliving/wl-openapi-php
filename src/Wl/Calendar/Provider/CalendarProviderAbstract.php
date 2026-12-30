<?php

namespace WlSdk\Wl\Calendar\Provider;

/**
 * Base class for all external calendar providers.
 *
 * Values:
 * - 895 (`Wl\Google\Calendar\GoogleCalendarProvider`): Google calendar provider class.
 * - 1381 (`Wl\Microsoft\Calendar\MicrosoftCalendarProvider`): Microsoft calendar provider class.
 */
class CalendarProviderAbstract
{
    /** Google calendar provider class. */
    public const GoogleCalendarProvider = 895;

    /** Microsoft calendar provider class. */
    public const MicrosoftCalendarProvider = 1381;
}
