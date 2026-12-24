<?php

namespace WlSdk\Wl\Ticket\Purchase;

use WlSdk\WlSdkClient;

/**
 * Sends the confirmation of the purchase with the tickets.
 */
class TicketPurchaseMail
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Sends the confirmation of the purchase with the tickets.
     *
     * Checks the access to the purchase, finds the order of tickets of the purchase, and sends the email with the
     * tickets and their QR codes to the buyer, or to `text_mail` if it is given. For a purchase of a guest, the
     * buyer
     * is the address that the guest gave when buying, and the email is not sent if neither that address nor
     * `text_mail`
     * is given. The email is not sent if the pattern is turned off in the business, or if the buyer has turned it
     * off
     * in the notification settings and no address is given. A guest, who is not signed in, gets the email at the
     * address of the order.  Staff also need access to the sales
     * report of the business of the purchase. The codes of the errors are listed in the description of the class.
     *
     * @return TicketPurchaseMailPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(TicketPurchaseMailPostRequest $request): TicketPurchaseMailPostResponse
    {
        return new TicketPurchaseMailPostResponse($this->client->request('/Wl/Ticket/Purchase/TicketPurchaseMail.json', $request->params(), 'POST'));
    }
}
