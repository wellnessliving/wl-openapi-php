<?php

namespace WlSdk\Wl\Reception\Roster\Design;

use WlSdk\WlSdkClient;

/**
 * Saves the settings of the Attendance Web App.
 */
class ReceptionRosterDesignEdit
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Saves the settings of the Attendance Web App.
     *
     * The caller must be a staff member with the access to the skin of the business. A setting that is not sent
     * keeps
     * its stored value; the other settings of the business are not changed. The settings are checked as on the
     * page
     * of the Attendance Web App in the back office, and the first refused value stops the request. The result
     * holds
     * the settings as they are saved.
     *
     * @return ReceptionRosterDesignEditPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(ReceptionRosterDesignEditPostRequest $request): ReceptionRosterDesignEditPostResponse
    {
        return new ReceptionRosterDesignEditPostResponse($this->client->request('/Wl/Reception/Roster/Design/ReceptionRosterDesignEdit.json', $request->params(), 'POST'));
    }
}
