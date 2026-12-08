<?php

namespace WlSdk\Wl\Service\Edit;

/**
 * State of displaying applicable purchase options during booking for staff and client.
 *
 * Values:
 * - 1 (`DISPLAY`): Display applicable purchase options during booking for clients and staff members.
 * - 3 (`HIDE`): Hide applicable purchase options from clients and staff members.
 * - 2 (`HIDE_FROM_CLIENTS`): Hide applicable purchase options from clients.
 */
class PromotionAvailableModeSid
{
    /** Display applicable purchase options during booking for clients and staff members. */
    public const DISPLAY = 1;

    /** Hide applicable purchase options from clients and staff members. */
    public const HIDE = 3;

    /** Hide applicable purchase options from clients. */
    public const HIDE_FROM_CLIENTS = 2;
}
