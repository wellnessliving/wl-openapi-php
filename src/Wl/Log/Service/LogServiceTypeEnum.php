<?php

namespace WlSdk\Wl\Log\Service;

/**
 * Types of the values that a microservice writes to Edit Log.
 *
 * A type decides how the value of a field of {@link \WlSdk\Wl\Log\Service\LogServiceAbstract} is checked and which
 * class of
 * `\Wl\Log\Data` shows it. A microservice that needs anything else sends it as {@link
 * \WlSdk\Wl\Log\Service\LogServiceTypeEnum}.
 *
 * Values:
 * - 3 (`AMOUNT`): An amount of money, always in the currency of the business. The value is a decimal string.
 * - 4 (`BOOL`): A boolean value.
 * - 5 (`DATE`): A date without a time, always local. The value is a date in the MySQL format.
 * - 6 (`DATETIME`): A date and a time, always in UTC. The value is a date and a time in the MySQL format.
 * - 7 (`TEXT_LIST`): A list of plain strings.
 * - 2 (`NUMBER`): A number. The value is a numeric string.
 * - 1 (`TEXT`): A text. Any other value is sent as a text.
 */
class LogServiceTypeEnum
{
    /** An amount of money, always in the currency of the business. The value is a decimal string. */
    public const AMOUNT = 3;

    /** A boolean value. */
    public const BOOL = 4;

    /** A date without a time, always local. The value is a date in the MySQL format. */
    public const DATE = 5;

    /** A date and a time, always in UTC. The value is a date and a time in the MySQL format. */
    public const DATETIME = 6;

    /** A list of plain strings. */
    public const TEXT_LIST = 7;

    /** A number. The value is a numeric string. */
    public const NUMBER = 2;

    /** A text. Any other value is sent as a text. */
    public const TEXT = 1;
}
