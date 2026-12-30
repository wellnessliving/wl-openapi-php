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
     * The caller must be a staff member of the business with the privilege to manage the Progress Log settings
     * there, or an administrator of the system. A business that has never saved its settings gets the defaults: an
     * update every day, nothing required.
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
     * Only the settings that are sent are changed, the others keep their stored values, with one exception: a
     * setting that works only together with another one is cleared when that one is switched off or changed. So
     * {@link \WlSdk\Wl\Member\Progress\Config\ConfigGetResponse::$i_day_prior} is cleared when {@link
     * \WlSdk\Wl\Member\Progress\Config\ConfigGetResponse::$is_require} becomes `false`,
     * {@link \WlSdk\Wl\Member\Progress\Config\ConfigGetResponse::$is_staff} when {@link
     * \WlSdk\Wl\Member\Progress\Config\ConfigGetResponse::$is_client} becomes `false`, and the day of the week and
     * of the month when {@link \WlSdk\Wl\Member\Progress\Config\ConfigGetResponse::$id_duration} changes. Such a
     * setting sent while the other one is off, or
     * is switched off in the same call, is refused.
     *
     * The settings are checked together after the change, and nothing is saved when any of them is wrong. The
     * result
     * holds all the settings as they are saved.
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
