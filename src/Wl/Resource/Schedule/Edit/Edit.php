<?php

namespace WlSdk\Wl\Resource\Schedule\Edit;

use WlSdk\WlSdkClient;

/**
 * Edits the period of the asset.
 */
class Edit
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Edits the period of the asset.
     *
     * Changes the dates, the times, the note or the asset of the period {@link
     * \WlSdk\Wl\Resource\Schedule\Edit\Edit}; only
     * the fields that are sent are changed. A change of the times, the note or the asset applies to the whole
     * period,
     * or only to the range {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit} - {@link
     * \WlSdk\Wl\Resource\Schedule\Edit\Edit}: the parts of the period
     * before and after the range stay as they are. If {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit} is set, the
     * bookings that the change
     * impacts are cancelled; if there are such bookings and {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit} is not
     * set, nothing is
     * saved, and the bookings are returned in {@link
     * \WlSdk\Wl\Resource\Schedule\Edit\EditPutResponse::$a_booking}, so that the user can confirm the call.
     *
     * @return EditPutResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function put(EditPutRequest $request): EditPutResponse
    {
        return new EditPutResponse($this->client->request('/Wl/Resource/Schedule/Edit/Edit.json', $request->params(), 'PUT'));
    }

    /**
     * Deletes the period of the asset.
     *
     * Deletes the period {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit} of an asset, or only the part of it within
     * the range
     * {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit} - {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit}: the parts
     * before and after the range stay.
     * The bookings of the asset within the deleted time are cancelled. If there are such bookings and
     * {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit} is not set, nothing is deleted, and the bookings are returned
     * in
     * {@link \WlSdk\Wl\Resource\Schedule\Edit\EditPutResponse::$a_booking}, so that the user can confirm the call.
     *
     * @return EditDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(EditDeleteRequest $request): EditDeleteResponse
    {
        return new EditDeleteResponse($this->client->request('/Wl/Resource/Schedule/Edit/Edit.json', $request->params(), 'DELETE'));
    }
}
