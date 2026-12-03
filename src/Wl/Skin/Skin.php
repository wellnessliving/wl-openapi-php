<?php

namespace WlSdk\Wl\Skin;

use WlSdk\WlSdkClient;

/**
 * Gets skin data.
 */
class Skin
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Gets skin data.
     *
     * Returns the skin settings and the main widget page URL for the given skin key.
     *
     * The skin of a schedule widget gives the list of its staff members twice: `filter-show.a_uid_staff` holds the
     * user keys, and the deprecated `filter-show.a_staff` holds the staff keys of the same staff members, for the
     * clients that still read it.
     *
     * @return SkinGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(SkinGetRequest $request): SkinGetResponse
    {
        return new SkinGetResponse($this->client->request('/Wl/Skin/Skin.json', $request->params(), 'GET'));
    }

    /**
     * Saves the specified skin fields.
     *
     * Applies the given field values to the skin data and logs the change when any field value has
     *  actually changed. The other values of the skin and its name, custom LESS, location, redirect and thank-you
     *  text keep their stored values.
     *
     * The skin of a schedule widget keeps the list of its staff members in the option `a_uid_staff` of the field
     *  `filter-show`, by their user keys. The deprecated option `a_staff`, by their staff keys, is still taken: it
     * is
     *  saved as `a_uid_staff`.
     *
     * @return SkinPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(SkinPostRequest $request): SkinPostResponse
    {
        return new SkinPostResponse($this->client->request('/Wl/Skin/Skin.json', $request->params(), 'POST'));
    }
}
