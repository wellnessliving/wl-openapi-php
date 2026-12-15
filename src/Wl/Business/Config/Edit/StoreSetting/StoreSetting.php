<?php

namespace WlSdk\Wl\Business\Config\Edit\StoreSetting;

use WlSdk\WlSdkClient;

/**
 * Returns the payment settings of the store of a business.
 */
class StoreSetting
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the payment settings of the store of a business.
     *
     * Returns the list of the standard payment methods with the accepted ones, the accepted card types, the
     * settings of
     * the tips with the preset tip percentages, the commissions of the staff members, the surcharges of credit
     * card and
     * ACH payments, the sales taxes with their locations, the active locations of the business itself, the kinds
     * of
     * items the taxes apply to, the selection of a
     * location at checkout with the location selected by default, the list of the discount codes at staff
     * checkout, the
     * purchases as a guest, the saving of the payment methods of the clients, the credit card that clients must
     * add to
     * register or to book, the name of the currency, and the links of the pages of the discount codes, of the
     * fields of
     * the client profile and of the staff members. A business that has not chosen its payment methods gets the
     * default
     * ones.
     *
     * @return StoreSettingGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(StoreSettingGetRequest $request): StoreSettingGetResponse
    {
        return new StoreSettingGetResponse($this->client->request('/Wl/Business/Config/Edit/StoreSetting/StoreSetting.json', $request->params(), 'GET'));
    }

    /**
     * Saves the payment settings of the store of a business.
     *
     * Saves only the fields that are sent: a field that is not sent keeps the value of the row that is locked for
     * the
     * saving. Nothing is saved if any of the sent fields is invalid. A sent list replaces the saved one, except
     * the list
     * of the taxes that is sent as changes ({@link \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSetting}): it
     * holds only the taxes to create
     * or to change, the keys of the taxes to remove are in {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSetting}, and every other saved
     * tax is kept. The change is written to the log of the store settings. Returns the saved settings, as the GET
     * request
     * does.
     *
     * @return StoreSettingPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(StoreSettingPostRequest $request): StoreSettingPostResponse
    {
        return new StoreSettingPostResponse($this->client->request('/Wl/Business/Config/Edit/StoreSetting/StoreSetting.json', $request->params(), 'POST'));
    }
}
