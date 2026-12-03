<?php

namespace WlSdk\Wl\Business\Waiver;

use WlSdk\WlSdkClient;

/**
 * Returns the online waiver of a business.
 */
class WaiverSetting
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the online waiver of a business.
     *
     * Returns the rules of signing the waiver, its text in the current language, the instructions shown with it,
     * and
     * the number of the clients who signed the saved text. A franchisee whose franchisor makes the clients sign
     * one
     * waiver across all the locations gets the waiver of the franchisor, without the number of the signed waivers.
     *
     * @return WaiverSettingGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(WaiverSettingGetRequest $request): WaiverSettingGetResponse
    {
        return new WaiverSettingGetResponse($this->client->request('/Wl/Business/Waiver/WaiverSetting.json', $request->params(), 'GET'));
    }

    /**
     * Saves the online waiver of a business.
     *
     * Saves only the fields that are sent: a field that is not sent keeps its value. Nothing is saved if a sent
     * field
     * is invalid. A new text of the waiver makes the current signed waivers old, so that the clients sign the new
     * text; the same text, or a text that is not sent, keeps them. Returns the saved values, as the GET request
     * does.
     *
     * @return WaiverSettingPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(WaiverSettingPostRequest $request): WaiverSettingPostResponse
    {
        return new WaiverSettingPostResponse($this->client->request('/Wl/Business/Waiver/WaiverSetting.json', $request->params(), 'POST'));
    }
}
