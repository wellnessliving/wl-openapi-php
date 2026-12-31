<?php

namespace WlSdk\Wl\Report\Filter\Purchase;

/**
 * Types of accounting.
 *
 * Values:
 * - 1 (`ACCRUAL`): Purchases that are made with account balance or gift cards.
 * - 3 (`ACCRUAL_AND_CASH`): Purchases that are made with account balance, gift cards, cash and other real money
 * payment methods.
 * - 2 (`CASH`): Purchase that are made with cash and other real money payment methods.
 */
class AccrualCashSid
{
    /** Purchases that are made with account balance or gift cards. */
    public const ACCRUAL = 1;

    /** Purchases that are made with account balance, gift cards, cash and other real money payment methods. */
    public const ACCRUAL_AND_CASH = 3;

    /** Purchase that are made with cash and other real money payment methods. */
    public const CASH = 2;
}
