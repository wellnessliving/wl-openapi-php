<?php

namespace WlSdk\Wl\Promotion\Staff;

use WlSdk\WlSdkClient;

/**
 * Returns the automatic commissions that the Purchase Option gives the staff members.
 */
class PromotionStaffList
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the automatic commissions that the Purchase Option gives the staff members.
     *
     * The result has the same staff members and commissions that the page of the Purchase Option shows: the active
     * staff members whose commission is for the online store. The caller must be a staff member of the business
     * with
     * the privilege to modify the commission rates of the products and the privilege to manage the Purchase Option
     * (for a Daily Deal, the privilege of the Daily Deals). The list is empty when the business does not give
     * automatic
     * commissions for the products. Nothing is saved.
     *
     * @return PromotionStaffListGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(PromotionStaffListGetRequest $request): PromotionStaffListGetResponse
    {
        return new PromotionStaffListGetResponse($this->client->request('/Wl/Promotion/Staff/PromotionStaffList.json', $request->params(), 'GET'));
    }
}
