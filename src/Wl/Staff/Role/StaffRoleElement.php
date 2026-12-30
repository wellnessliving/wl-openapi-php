<?php

namespace WlSdk\Wl\Staff\Role;

use WlSdk\WlSdkClient;

/**
 * Returns a staff role of a business.
 */
class StaffRoleElement
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns a staff role of a business.
     *
     * Returns the title, the description, whether the role is active, every permission with its value, the choices
     * of
     * Services and schedules and of Amending forms, and the reports of every report category that the role may
     * open.
     * A default role that the business never changed is returned with its default values. The role is named by its
     * key
     * or, for a default role, by its ID.
     *
     * @return StaffRoleElementGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(StaffRoleElementGetRequest $request): StaffRoleElementGetResponse
    {
        return new StaffRoleElementGetResponse($this->client->request('/Wl/Staff/Role/StaffRoleElement.json', $request->params(), 'GET'));
    }

    /**
     * Creates or changes a staff role of a business.
     *
     * Without the key and the ID of a role, creates a custom role, which is active unless the request says
     * otherwise
     * and must have a title. With the key, changes that role; with the ID of a default role, changes the copy of
     * the
     * default role that the business has, or makes the copy when the business has none. Only the fields that are
     * sent
     * are changed: a permission and a report category that are not sent keep their values. Nothing is saved if a
     * check
     * fails. A role that staff members have is turned off only together with the role to move them to; the staff
     * members who are moved are returned. Returns the key of the saved role.
     *
     * @return StaffRoleElementPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(StaffRoleElementPostRequest $request): StaffRoleElementPostResponse
    {
        return new StaffRoleElementPostResponse($this->client->request('/Wl/Staff/Role/StaffRoleElement.json', $request->params(), 'POST'));
    }
}
