<?php

namespace WlSdk\Wl\Ticket;

use WlSdk\WlSdkClient;

/**
 * Returns the contract of an order of the check-in list.
 */
class TicketContract
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the contract of an order of the check-in list.
     *
     * Returns the status of the contract, the time of the decision, the staff member who skipped the contract, and
     * the text of the contract: the copy saved at the sale, not the current terms of the event. The access is the
     * same
     * as for the check-in list: a staff member with access to the business, access to the location of the session
     * and
     * the attendance privilege for the session; the access to the sales report is not needed. Errors
     * (`UserException`): `access-backend` if the user has no staff session or no access to the business;
     * `class-period-nx` if the session does not exist in the business; `access-location` if the staff member has
     * no
     * access to the location of the session; `access` if the staff member has no attendance privilege for the
     * session; `ticket-nx` if the session is not a session of a ticketed event; `ticket-hide` if ticketed events
     * are
     * turned off for the business; `order-nx` if the order has no ticket of the session that is not removed.
     *
     * @return TicketContractGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(TicketContractGetRequest $request): TicketContractGetResponse
    {
        return new TicketContractGetResponse($this->client->request('/Wl/Ticket/TicketContract.json', $request->params(), 'GET'));
    }
}
