<?php

namespace WlSdk\Wl\Staff\Schedule\Edit;

use WlSdk\WlSdkClient;

/**
 * Changes the working hours for a range of dates.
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
     * Changes the working hours for a range of dates.
     *
     * Applies the changes to the part of the selected working hours that falls into the range; the part before the
     * range and the part after it keep the old values. Only the fields that are sent are changed. The appointments
     * that the new working hours leave out are cancelled when `is_appointment_cancel` is set, and kept otherwise;
     * the
     * clients are told about it when `is_inform_mail` or `is_inform_sms` is set.
     *
     * @return EditPutResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function put(EditPutRequest $request): EditPutResponse
    {
        return new EditPutResponse($this->client->request('/Wl/Staff/Schedule/Edit/Edit.json', $request->params(), 'PUT'));
    }

    /**
     * Deletes the working hours for a range of dates.
     *
     * Deletes the part of the selected working hours that falls into the range; the part before the range and the
     * part after it stay. The appointments of the staff member in the deleted part are cancelled, and the clients
     * are
     * told about it when `is_inform_mail` or `is_inform_sms` is set.
     *
     * @return EditDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(EditDeleteRequest $request): EditDeleteResponse
    {
        return new EditDeleteResponse($this->client->request('/Wl/Staff/Schedule/Edit/Edit.json', $request->params(), 'DELETE'));
    }
}
