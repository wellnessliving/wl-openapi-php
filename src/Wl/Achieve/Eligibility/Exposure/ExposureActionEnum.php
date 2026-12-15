<?php

namespace WlSdk\Wl\Achieve\Eligibility\Exposure;

/**
 * What the Achieve widget reports about a health offer, for the exposure-recording API (WL-95593, D9).
 *
 * The identifier (a number), not the case name, crosses the API border ({@link
 * \WlSdk\Wl\Achieve\Eligibility\Api\Exposure}): the widget sends
 * `id_action`.
 *
 * Values:
 * - 1 (`SHOWN`): The offer was shown to the client. Raises the exposure count.
 * - 2 (`SLIDEOUT_CLOSE`): The client closed the slide-out. Starts the slide-out hide window.
 */
class ExposureActionEnum
{
    /** The offer was shown to the client. Raises the exposure count. */
    public const SHOWN = 1;

    /** The client closed the slide-out. Starts the slide-out hide window. */
    public const SLIDEOUT_CLOSE = 2;
}
