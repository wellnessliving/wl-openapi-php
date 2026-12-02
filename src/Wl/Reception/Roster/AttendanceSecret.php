<?php

namespace WlSdk\Wl\Reception\Roster;

use WlSdk\WlSdkClient;

/**
 * Gets the secret string for Attendance Kiosk requests.
 */
class AttendanceSecret
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Gets the secret string for Attendance Kiosk requests.
     *
     * Requires backend access and validates that the specified location belongs to the given business, then
     * returns
     * the secret token used to authenticate Attendance Kiosk API requests.
     *
     * The signed-in staff member is linked to the secret: the kiosk then shows only the sessions and the
     * attendance
     * lists that this staff member may see. A new setup of the kiosk links the staff member who makes it.
     *
     * @return AttendanceSecretGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(AttendanceSecretGetRequest $request): AttendanceSecretGetResponse
    {
        return new AttendanceSecretGetResponse($this->client->request('/Wl/Reception/Roster/AttendanceSecret.json', $request->params(), 'GET'));
    }
}
