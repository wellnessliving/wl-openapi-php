<?php

namespace WlSdk\Wl\Member\Progress\Config;

use WlSdk\WlSdkClient;

/**
 * Returns the Progress Log settings of a business.
 */
class Config
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the Progress Log settings of a business.
     *
     * The caller must be a staff member of the business with the privilege to manage the Progress Log settings.
     * A business that has never saved its settings gets the defaults: an update every day, nothing required.
     *
     * @return ConfigGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(ConfigGetRequest $request): ConfigGetResponse
    {
        return new ConfigGetResponse($this->client->request('/Wl/Member/Progress/Config/Config.json', $request->params(), 'GET'));
    }

    /**
     * Saves the Progress Log settings of a business.
     *
     * Only the settings that are sent are changed, the others keep their stored values. The settings are checked
     * together after the change, and nothing is saved when any of them is wrong. The result holds all the settings
     * as they are saved.
     *
     * @return ConfigPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(ConfigPostRequest $request): ConfigPostResponse
    {
        return new ConfigPostResponse($this->client->request('/Wl/Member/Progress/Config/Config.json', $request->params(), 'POST'));
    }
}
