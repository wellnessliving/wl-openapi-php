<?php

namespace WlSdk;

/**
 * Class to work with image repeat types. See more:
 * http://www.w3.org/TR/css3-background/#the-background-repeat.
 *
 * Values:
 * - 1 (`REPEAT`): The image is repeated in this direction as often as needed to cover the background painting area.
 * - 2 (`REPEAT_NO`): The image is placed once and not repeated in this direction.
 * - 3 (`REPEAT_X`): Computes to `repeat no-repeat`.
 * - 4 (`REPEAT_Y`): Computes to `no-repeat repeat`.
 * - 5 (`ROUND`): The image is repeated as often as will fit within the background positioning area.
 * - 6 (`SPACE`): The image is repeated as often as will fit within the background positioning area without being
 * clipped
 *   and then the images are spaced out to fill the area.
 */
class AImageRepeatSid
{
    /** The image is repeated in this direction as often as needed to cover the background painting area. */
    public const REPEAT = 1;

    /** The image is placed once and not repeated in this direction. */
    public const REPEAT_NO = 2;

    /** Computes to `repeat no-repeat`. */
    public const REPEAT_X = 3;

    /** Computes to `no-repeat repeat`. */
    public const REPEAT_Y = 4;

    /** The image is repeated as often as will fit within the background positioning area. */
    public const ROUND = 5;

    /** The image is repeated as often as will fit within the background positioning area without being clipped */
    public const SPACE = 6;
}
