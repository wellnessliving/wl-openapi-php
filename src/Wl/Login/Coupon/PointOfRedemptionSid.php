<?php

namespace WlSdk\Wl\Login\Coupon;

/**
 * List of point of redemptions.
 *
 * Last ID: 3.
 *
 * Values:
 * - 1 (`CLIENT_PROFILE`): If gift card got redeemed at the client's profile.
 * - 2 (`ONLINE_STORE`): If gift card got redeemed at the online store in the staff’s backend, Client Web App,
 * Achieve App, or Elevate App.
 */
class PointOfRedemptionSid
{
    /** If gift card got redeemed at the client's profile. */
    public const CLIENT_PROFILE = 1;

    /** If gift card got redeemed at the online store in the staff’s backend, Client Web App, Achieve App, or Elevate App. */
    public const ONLINE_STORE = 2;
}
