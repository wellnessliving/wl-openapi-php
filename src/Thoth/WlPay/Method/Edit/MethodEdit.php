<?php

namespace WlSdk\Thoth\WlPay\Method\Edit;

use WlSdk\WlSdkClient;

/**
 * Returns the custom payment methods of the business and the options of the payment from the account balance.
 */
class MethodEdit
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the custom payment methods of the business and the options of the payment from the account balance.
     *
     * Returns each custom method with its name, the standard method that it works like, whether it is turned on,
     * whether clients may pay with it online and go into a negative balance with it, and whether it may be
     * deleted.
     *
     * @return MethodEditGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(MethodEditGetRequest $request): MethodEditGetResponse
    {
        return new MethodEditGetResponse($this->client->request('/Thoth/WlPay/Method/Edit/MethodEdit.json', $request->params(), 'GET'));
    }

    /**
     * Adds a custom payment method, or changes one, or changes the options of the payment from the account balance.
     *
     * A new method is added when {@link \WlSdk\Thoth\WlPay\Method\Edit\MethodEdit} is `''`: then its name and the
     * standard method
     * that it works like are required, and it is turned on. For an existing method every field that is not sent
     * keeps
     * its saved value; the standard method that it works like can not be changed. With
     * {@link \WlSdk\Thoth\WlPay\Method\Edit\MethodEdit} the options of the account balance are changed. With
     * {@link \WlSdk\Thoth\WlPay\Method\Edit\MethodEdit} and {@link \WlSdk\Thoth\WlPay\Method\Edit\MethodEdit} the
     * methods of the
     * lists are turned on and off, which the button Save changes of the page does. The change applies at once and
     * is
     * written to the log of the store settings. The key of the saved method is returned in
     * {@link \WlSdk\Thoth\WlPay\Method\Edit\MethodEditPostResponse::$k_pay_method_save}; it is `''` when the lists
     * are saved.
     *
     * @return MethodEditPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(MethodEditPostRequest $request): MethodEditPostResponse
    {
        return new MethodEditPostResponse($this->client->request('/Thoth/WlPay/Method/Edit/MethodEdit.json', $request->params(), 'POST'));
    }

    /**
     * Deletes a custom payment method of the business.
     *
     * The method is deleted at once, and the deletion is written to the log of the store settings. A method that
     * any
     * payment was ever recorded with can not be deleted: it can be turned off instead.
     *
     * @return MethodEditDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(MethodEditDeleteRequest $request): MethodEditDeleteResponse
    {
        return new MethodEditDeleteResponse($this->client->request('/Thoth/WlPay/Method/Edit/MethodEdit.json', $request->params(), 'DELETE'));
    }
}
