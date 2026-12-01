<?php

namespace WlSdk\Wl\Service\Editor;

use WlSdk\WlSdkClient;

/**
 * Moves an appointment type to another category, and sets the order of the appointment types of a category.
 */
class AppointmentMove
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Moves an appointment type to another category, and sets the order of the appointment types of a category.
     *
     * Moves the appointment type to the category {@link \WlSdk\Wl\Service\Editor\AppointmentMove} when it is
     * given, and
     * sets the order {@link \WlSdk\Wl\Service\Editor\AppointmentMove} when it is given; at least one of them is
     * required. A change
     * of the category or of the order turns the sorting of the appointment types of the business to the custom
     * order,
     * and keeps the direction of the sorting that the business has. Returns the category of the appointment type
     * after
     * the call and all the appointment types of that category in their order.
     *
     * @return AppointmentMovePostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(AppointmentMovePostRequest $request): AppointmentMovePostResponse
    {
        return new AppointmentMovePostResponse($this->client->request('/Wl/Service/Editor/AppointmentMove.json', $request->params(), 'POST'));
    }
}
