<?php

namespace WlSdk\Wl\Appointment\Phone;

use WlSdk\WlSdkClient;

/**
 * Returns the number of the visit or the default number for a future booking.
 */
class Phone
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the number of the visit or the default number for a future booking.
     *
     * The number of a visit is returned wherever the appointment is returned, like the meeting link of a virtual
     * appointment: to the client of the visit, to the user who booked it, to a WellnessLiving admin with the
     * privilege
     * `rs.appointment.edit` and to active staff of the business.
     * The default number for a future booking is available to a user with the {@link
     * \WlSdk\Wl\Privilege\PrivilegeSid}
     * privilege for the client. The number is returned in the international E.164 format.
     *
     * For a visit, also returns what a change of the number for this and all following sessions
     * ({@link \WlSdk\Wl\Appointment\Edit\EditRangeSid} in the PUT request) would change: `i_forward`,
     * `dl_forward_last`,
     * `is_forward_endless` and `i_forward_different`. They are built from the same selection of the visits as the
     * PUT
     * request, so `i_forward` is the number of the visits that such a PUT request changes. They are empty (`0`,
     * `''`,
     * `false`) if the current user may see the number, but may not change it now.
     *
     * @return PhoneGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(PhoneGetRequest $request): PhoneGetResponse
    {
        return new PhoneGetResponse($this->client->request('/Wl/Appointment/Phone/Phone.json', $request->params(), 'GET'));
    }

    /**
     * Changes the number of the visit.
     *
     * The number may be changed by the client of the visit and by the user who booked it, also if they are staff
     * of the
     * business (active or former), by a WellnessLiving admin with the privilege `rs.appointment.edit`, and by any
     * other
     * active staff member only for their own appointment and with the privilege to schedule future appointments.
     * The number of a cancelled visit may not be changed. After the appointment has started, only a WellnessLiving
     * admin and staff who may change the number as staff may change it; the client and the user who booked may
     * not.
     * The pencil to change the number in the client profile is shown by the same rule.
     * Returns the saved number in the international E.164 format.
     *
     * With `id_edit_range` {@link \WlSdk\Wl\Appointment\Edit\EditRangeSid}, the number of a recurring Phone Call
     * is changed for the
     * visit and for the following visits of its series: the visits of the same client in the same series that have
     * a
     * later date and have not started, are not cancelled, are Phone Calls and whose number the current user may
     * change. The visits that fail the rule are skipped, not refused. All the visits get the number in one
     * transaction, or none of them does. One activity feed entry of the client tells the change of all of them; no
     * entry is written if no number changed. `i_visit_change` and `a_visit_change` tell the visits that the change
     * covered, also those that already had the number.
     *
     * @return PhonePutResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function put(PhonePutRequest $request): PhonePutResponse
    {
        return new PhonePutResponse($this->client->request('/Wl/Appointment/Phone/Phone.json', $request->params(), 'PUT'));
    }
}
