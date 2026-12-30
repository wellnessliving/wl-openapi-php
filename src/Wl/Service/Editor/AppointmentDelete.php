<?php

namespace WlSdk\Wl\Service\Editor;

use WlSdk\WlSdkClient;

/**
 * Deletes an appointment type.
 */
class AppointmentDelete
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Deletes an appointment type.
     *
     * The delete is permanent and cannot be undone. It is refused while the appointment type has reservations that
     * are not cancelled, or purchase items. The appointment type goes out of the service bundles that hold it, and
     * a
     * bundle left with fewer than two appointment types is turned off. Returns the service bundles that held the
     * appointment type.
     *
     * @return AppointmentDeleteDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(AppointmentDeleteDeleteRequest $request): AppointmentDeleteDeleteResponse
    {
        return new AppointmentDeleteDeleteResponse($this->client->request('/Wl/Service/Editor/AppointmentDelete.json', $request->params(), 'DELETE'));
    }
}
