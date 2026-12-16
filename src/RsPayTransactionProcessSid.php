<?php

namespace WlSdk;

/**
 * Transactions types that payment gateways can perform.
 *
 * Last used ID: 13
 *
 * Values:
 * - 11 (`AUTH_ENROLLMENT`): Payer authentication - checking of authentication enrollment.
 * - 10 (`AUTH_SETUP`): Payer authentication - setup of authentication process.
 * - 12 (`AUTH_VALIDATE`): Payer authentication - validate of authentication results.
 * - 6 (`AUTHORIZE`): Money authorization, see http://en.wikipedia.org/wiki/Authorization_hold.
 * - 13 (`INFO`): This transaction process is used whenever we need add any transaction information, but this should
 * not affect transaction state/status.
 *   For example for Nuvei Card Swiper: payment is done successfully, but we receive Nuvei transaction id later via
 * webhook. We should attach
 *   this information to transaction, but its status should not change.
 * - 2 (`PURCHASE`): Purchase using full Credit Card data.
 * - 5 (`PURCHASE_POS`): Purchase using magnet stripe data.
 * - 4 (`PURCHASE_REPEAT`): Purchase repeating using reference to previous transaction or card.
 * - 3 (`REFUND`): Money refund.
 * - 7 (`SETTLE`): Transaction became settled.
 * - 8 (`STORE`): Credit card or bank account data is stored to merchant vault.
 * - 1 (`VERIFY`): Card data (including address) verification.
 * - 9 (`VOID`): VOID operation was applied.
 */
class RsPayTransactionProcessSid
{
    /** Payer authentication - checking of authentication enrollment. */
    public const AUTH_ENROLLMENT = 11;

    /** Payer authentication - setup of authentication process. */
    public const AUTH_SETUP = 10;

    /** Payer authentication - validate of authentication results. */
    public const AUTH_VALIDATE = 12;

    /** Money authorization, see http://en.wikipedia.org/wiki/Authorization_hold. */
    public const AUTHORIZE = 6;

    /** This transaction process is used whenever we need add any transaction information, but this should not affect transaction state/status. */
    public const INFO = 13;

    /** Purchase using full Credit Card data. */
    public const PURCHASE = 2;

    /** Purchase using magnet stripe data. */
    public const PURCHASE_POS = 5;

    /** Purchase repeating using reference to previous transaction or card. */
    public const PURCHASE_REPEAT = 4;

    /** Money refund. */
    public const REFUND = 3;

    /** Transaction became settled. */
    public const SETTLE = 7;

    /** Credit card or bank account data is stored to merchant vault. */
    public const STORE = 8;

    /** Card data (including address) verification. */
    public const VERIFY = 1;

    /** VOID operation was applied. */
    public const VOID = 9;
}
