<?php

namespace WlSdk\Wl\Resource\Image;

/**
 * Types of assets' images.
 *
 * Last used ID: 3.
 *
 * Values:
 * - 2 (`ICON`): Predefined icon.
 * - 3 (`PICTURE`): Manually uploaded picture.
 * - 1 (`SHAPE`): Geometric figure.
 */
class ImageSid
{
    /** Predefined icon. */
    public const ICON = 2;

    /** Manually uploaded picture. */
    public const PICTURE = 3;

    /** Geometric figure. */
    public const SHAPE = 1;
}
