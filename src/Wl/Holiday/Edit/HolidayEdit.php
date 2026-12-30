<?php

namespace WlSdk\Wl\Holiday\Edit;

use WlSdk\WlSdkClient;

/**
 * Returns a closed day.
 */
class HolidayEdit
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns a closed day.
     *
     * Returns the dates, the title, the locations and the classes, the events and the services of the closed day,
     * and
     * the default texts that inform the clients about the cancellation of their visits, and whether the user may
     * close
     * the whole business. Without the key of a closed day returns the values of a new closed day: today, for the
     * whole
     * business, cancelling all the classes, the events and the services.
     *
     * @return HolidayEditGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(HolidayEditGetRequest $request): HolidayEditGetResponse
    {
        return new HolidayEditGetResponse($this->client->request('/Wl/Holiday/Edit/HolidayEdit.json', $request->params(), 'GET'));
    }

    /**
     * Creates or edits a closed day.
     *
     * Creates a new closed day of the business when no key of a closed day is sent, and edits the closed day
     * otherwise. An edit changes only the fields that are sent and keeps the stored values of the others. The
     * saving
     * cancels the visits of the dates of the closed day and informs the clients of
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayEditGetResponse::$a_inform_client} in the ways that are switched on.
     * Returns the key of the saved closed
     * day in the field {@link \WlSdk\Wl\Holiday\Edit\HolidayEditPostResponse::$k_holiday_save}.
     *
     * @return HolidayEditPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(HolidayEditPostRequest $request): HolidayEditPostResponse
    {
        return new HolidayEditPostResponse($this->client->request('/Wl/Holiday/Edit/HolidayEdit.json', $request->params(), 'POST'));
    }

    /**
     * Removes a closed day.
     *
     * Removes the closed day of the business. The visits that the closed day canceled stay canceled. The user must
     * have
     * the access to every location of the closed day, and for a closed day of all the locations also the access to
     * all the locations and the privilege to edit the business.
     *
     * @return HolidayEditDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(HolidayEditDeleteRequest $request): HolidayEditDeleteResponse
    {
        return new HolidayEditDeleteResponse($this->client->request('/Wl/Holiday/Edit/HolidayEdit.json', $request->params(), 'DELETE'));
    }
}
