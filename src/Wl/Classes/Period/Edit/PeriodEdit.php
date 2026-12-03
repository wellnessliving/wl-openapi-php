<?php

namespace WlSdk\Wl\Classes\Period\Edit;

use WlSdk\WlSdkClient;

/**
 * Adds schedules of a class or of an event, with their sessions.
 */
class PeriodEdit
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Adds schedules of a class or of an event, with their sessions.
     *
     * Adds a schedule for every day of the week and every start time, as the form that adds a schedule in the back
     * office does, with the same checks and the same effects: the clients enrolled in the whole event are booked
     * into
     * the new sessions of a block event, and the new sessions are promoted by the automations of the business,
     * unless
     * `is_notify_skip` is set. With `is_block_new` a new instance of the event is added, and the schedules are
     * added
     * to it. A schedule of one date on a closed day of the location needs the confirmation `is_confirm`: without
     * it
     * the request is refused with the error `holiday`. Requires the access to the backend of the business and the
     * right to schedule the class; during an import of the schedules the business is refused with the error
     * `import`.
     * Returns the added schedules.
     *
     * @return PeriodEditPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(PeriodEditPostRequest $request): PeriodEditPostResponse
    {
        return new PeriodEditPostResponse($this->client->request('/Wl/Classes/Period/Edit/PeriodEdit.json', $request->params(), 'POST'));
    }

    /**
     * Removes an instance of an event with all its sessions.
     *
     * Removes an instance of an event whose enrollment block has another active instance, as the Remove button of
     * the
     * list of the schedules of an event does. The requirements of the visits of the instance pass to another
     * active
     * instance, which is returned. An instance with a visit that is not cancelled is refused with the error
     * `visit-x`,
     * and a class that is not an event and the last active instance of an event with the error `instance-last`.
     * Requires the access to the backend of the business and the right to edit the class or the event.
     *
     * @return PeriodEditDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(PeriodEditDeleteRequest $request): PeriodEditDeleteResponse
    {
        return new PeriodEditDeleteResponse($this->client->request('/Wl/Classes/Period/Edit/PeriodEdit.json', $request->params(), 'DELETE'));
    }
}
