<?php

namespace WlSdk\Wl\Appointment\View;

use WlSdk\WlSdkClient;

/**
 * Returns the join link of a non-integrated virtual appointment.
 */
class LinkJoinInfo
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the join link of a non-integrated virtual appointment.
     *
     * Works for the staff who may edit the appointment. The link is the one entered for the appointment by hand;
     * an
     * empty string is returned when no link was entered, when the appointment is not for a service, or when the
     * virtual provider of the service is not non-integrated.
     *
     * @return LinkJoinInfoGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(LinkJoinInfoGetRequest $request): LinkJoinInfoGetResponse
    {
        return new LinkJoinInfoGetResponse($this->client->request('/Wl/Appointment/View/LinkJoinInfo.json', $request->params(), 'GET'));
    }
}
