<?php

namespace WlSdk\Wl\Log\Service;

/**
 * Types of the values that a microservice writes to Edit Log.
 *
 * A type decides how the value of a field of {@link \WlSdk\Wl\Log\Service\LogServiceAbstract} is checked and which
 * class shows it. A
 * microservice that needs anything else sends it as {@link \WlSdk\Wl\Log\Service\LogServiceTypeEnum}.
 *
 * Last used ID: 11.
 *
 * Values:
 * - 3 (`AMOUNT`): An amount of money, always in the currency of the business. The value is a decimal string, for
 * example `10.00`.
 * - 4 (`BOOL`): A boolean value.
 * - 9 (`CHANGED`): A value that only says that it changed, for example a hash of an image or of a style sheet. The
 * value is any text:
 *   the page of Edit Log shows the word "Changed" instead of it, and the text export shows the value as it is, so a
 *   hash is sent, never the content itself.
 * - 8 (`COLOR`): A colour. The value is six hexadecimal digits with or without `#` before them, for example `#ff0000`,
 * or
 *   `transparent`; the log shows a swatch of the colour.
 * - 5 (`DATE`): A date without a time, always local. The value is a date in the MySQL format, for example
 * `2026-12-01`.
 * - 6 (`DATETIME`): A date and a time, always in UTC. The value is a date and a time in the MySQL format, for example
 *   `2026-12-01 10:00:00`.
 * - 2 (`NUMBER`): A number. The value is a numeric string, for example `5`.
 * - 11 (`OPTION`): One of the options of a choice. The value is the identifier of the option, lowercase Latin letters,
 * digits and
 *   underscores that begin with a letter, for example `all_day`; the log shows the word of the identifier from
 *   `a_label` of the field.
 * - 10 (`PERCENT`): A percent from 0 to 100. The value is a numeric string, for example `55.5`, and the log shows it
 * with `%`.
 * - 1 (`TEXT`): A text. Any other value is sent as a text.
 * - 7 (`TEXT_LIST`): A list of plain strings.
 */
class LogServiceTypeEnum
{
    /** An amount of money, always in the currency of the business. The value is a decimal string, for example `10.00`. */
    public const AMOUNT = 3;

    /** A boolean value. */
    public const BOOL = 4;

    /** A value that only says that it changed, for example a hash of an image or of a style sheet. The value is any text: */
    public const CHANGED = 9;

    /** A colour. The value is six hexadecimal digits with or without `#` before them, for example `#ff0000`, or */
    public const COLOR = 8;

    /** A date without a time, always local. The value is a date in the MySQL format, for example `2026-12-01`. */
    public const DATE = 5;

    /** A date and a time, always in UTC. The value is a date and a time in the MySQL format, for example */
    public const DATETIME = 6;

    /** A number. The value is a numeric string, for example `5`. */
    public const NUMBER = 2;

    /** One of the options of a choice. The value is the identifier of the option, lowercase Latin letters, digits and */
    public const OPTION = 11;

    /** A percent from 0 to 100. The value is a numeric string, for example `55.5`, and the log shows it with `%`. */
    public const PERCENT = 10;

    /** A text. Any other value is sent as a text. */
    public const TEXT = 1;

    /** A list of plain strings. */
    public const TEXT_LIST = 7;
}
