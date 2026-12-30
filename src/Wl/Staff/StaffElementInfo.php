<?php

namespace WlSdk\Wl\Staff;

use WlSdk\WlSdkClient;

/**
 * Gets the information of a staff member in a business.
 */
class StaffElementInfo
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Gets the information of a staff member in a business.
     *
     * The caller must be allowed to edit the staff member in the business. The business must be active and not
     * removed, and the user must be a staff member of the business.
     *
     * @return StaffElementInfoGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(StaffElementInfoGetRequest $request): StaffElementInfoGetResponse
    {
        return new StaffElementInfoGetResponse($this->client->request('/Wl/Staff/StaffElementInfo.json', $request->params(), 'GET'));
    }
}
