<?php

namespace WlSdk\Wl\Login\Coupon;

use WlSdk\WlSdkClient;

/**
 * Retrieves the information about a sold gift card of the business.
 */
class CouponInfo
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Retrieves the information about a sold gift card of the business.
     *
     * Send either the number of the gift card or its key. The staff member needs the privilege to see the sales
     * report.
     *
     * The status is "Redeemed" when the gift card was used at least once, otherwise "Deactivated" when the gift
     * card
     * is deactivated, otherwise "Expired" when the last day of the gift card is in the past, otherwise "Not
     * redeemed".
     *
     * @return CouponInfoGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(CouponInfoGetRequest $request): CouponInfoGetResponse
    {
        return new CouponInfoGetResponse($this->client->request('/Wl/Login/Coupon/CouponInfo.json', $request->params(), 'GET'));
    }
}
