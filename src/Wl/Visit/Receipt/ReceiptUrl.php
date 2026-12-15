<?php

namespace WlSdk\Wl\Visit\Receipt;

use WlSdk\WlSdkClient;

/**
 * Gives the links to the receipt of a visit.
 */
class ReceiptUrl
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Gives the links to the receipt of a visit.
     *
     * The caller must be signed in as a staff member who has access to the business and may see the profile of the
     * client of the visit. A visit of a walk-in client gets the links too.
     *
     * The links open the receipt without a login for one hour
     * . The receipt shows what
     * the caller may see: the diagnostic billing codes are shown only to a staff member who may assign billing
     * codes.
     * Each opening of a link is saved as a view of the receipt by the caller. When a link is opened, the access of
     * the
     * caller is checked again, so a link given to a staff member who has lost the access since does not open the
     * receipt.
     * Whoever has a link opens the receipt until the link expires, so a link is given only to the person who asked
     * for
     * it.
     *
     * Errors, by their codes:
     * <ul>
     *   <li>`access-uid`: nobody is signed in.</li>
     *   <li>`id-empty`, `id-invalid`, `id-nx`: the key of the business or of the visit is empty, has a wrong form
     * or
     *     does not exist; the field of the error names the key.</li>
     *   <li>`access-business`: the caller has no access to the business.</li>
     *   <li>`access-profile`: the caller may not see the profile of the client of the visit.</li>
     * </ul>
     *
     * @return ReceiptUrlGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(ReceiptUrlGetRequest $request): ReceiptUrlGetResponse
    {
        return new ReceiptUrlGetResponse($this->client->request('/Wl/Visit/Receipt/ReceiptUrl.json', $request->params(), 'GET'));
    }
}
