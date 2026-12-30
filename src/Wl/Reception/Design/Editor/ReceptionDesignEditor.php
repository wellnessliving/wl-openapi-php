<?php

namespace WlSdk\Wl\Reception\Design\Editor;

use WlSdk\WlSdkClient;

/**
 * Saves the settings of the Self Check-In kiosk.
 */
class ReceptionDesignEditor
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Saves the settings of the Self Check-In kiosk.
     *
     * The caller must be a staff member with the access to the skin of the business. A setting that is not sent
     * keeps
     * its stored value; the other settings of the business are not changed. The sent settings are put over the
     * stored
     * ones, and the result is checked as on the page of the Self Check-In kiosk in the back office. Every refused
     * value
     * is reported on its own field in one error, and nothing is saved then. The result holds the settings as they
     * are
     * saved.
     *
     * @return ReceptionDesignEditorPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(ReceptionDesignEditorPostRequest $request): ReceptionDesignEditorPostResponse
    {
        return new ReceptionDesignEditorPostResponse($this->client->request('/Wl/Reception/Design/Editor/ReceptionDesignEditor.json', $request->params(), 'POST'));
    }
}
