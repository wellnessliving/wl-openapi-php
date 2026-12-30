<?php

namespace WlSdk\Wl\Page\Backend\Header;

/**
 * Types of buttons in the top header panel of quick access.
 *
 * Defines how text labels will be placed among the icons.
 *
 * Order is not alphabetical, because we want to show these settings always in the fixed order. And also we don't
 * expect
 * that there will be lot of options in this list, so alphabetical order is not necessary.
 *
 * Last used ID: 3.
 *
 * Values:
 * - 1 (`HIDE`): Shows only icon, text label will be hidden.
 * - 2 (`RIGHT`): Shows text label on the right side from the icon.
 * - 3 (`UNDER`): Shows text under the icon.
 */
class ButtonTypeSid
{
    /** Shows only icon, text label will be hidden. */
    public const HIDE = 1;

    /** Shows text label on the right side from the icon. */
    public const RIGHT = 2;

    /** Shows text under the icon. */
    public const UNDER = 3;
}
