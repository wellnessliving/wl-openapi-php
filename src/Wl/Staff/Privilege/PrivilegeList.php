<?php

namespace WlSdk\Wl\Staff\Privilege;

use WlSdk\WlSdkClient;

/**
 * Returns the list of privileges and the staff role of the user in the given business.
 */
class PrivilegeList
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the list of privileges and the staff role of the user in the given business.
     *
     * Returns the access profile of the user for the given business: staff privileges by ID, named admin
     * privileges, a flag indicating super-admin status, and the staff role of the user in the business.
     *
     * The API can be called:
     * * by the signed-in user, to check their own privileges;
     * * by a `WellnessLiving` administrator , to check
     *   the privileges of any user;
     * * by a staff member with the {@link \WlSdk\Wl\Privilege\PrivilegeSid} privilege in the business, to check
     * the
     *   privileges of another active staff member of the same business.
     *
     * The named admin privileges are returned only when the user checks their own privileges, and are empty
     * otherwise.
     *
     * @return PrivilegeListGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(PrivilegeListGetRequest $request): PrivilegeListGetResponse
    {
        return new PrivilegeListGetResponse($this->client->request('/Wl/Staff/Privilege/PrivilegeList.json', $request->params(), 'GET'));
    }
}
