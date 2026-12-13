<?php

namespace WlSdk\Wl\Member\Progress\Field;

use WlSdk\WlSdkClient;

/**
 * Returns the Progress Log measurements of the business.
 */
class FieldList
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the Progress Log measurements of the business.
     *
     * Returns every measurement of the business with its key, title, current and allowed units, current and
     * allowed
     * types, and its flags, active and inactive alike, sorted by the default order of the measurements. A
     * measurement
     * that the business has no row for yet gets its row created by this call, inactive and with the default unit
     * and type, as the page of the measurements in the back office does. The user must be able to enter the
     * backend
     * of the business (a staff member or a user of the system allowed there, from an allowed IP address, while the
     * business is active and not removed) and have the privilege to manage the Progress Log there, or be an
     * administrator of the system.
     *
     * @return FieldListGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(FieldListGetRequest $request): FieldListGetResponse
    {
        return new FieldListGetResponse($this->client->request('/Wl/Member/Progress/Field/FieldList.json', $request->params(), 'GET'));
    }
}
