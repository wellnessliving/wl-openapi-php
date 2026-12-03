<?php

namespace WlSdk\Wl\Business\Edit\General;

use WlSdk\WlSdkClient;

/**
 * Returns the general information of a business.
 */
class General
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the general information of a business.
     *
     * Returns the legal name, the business type, the phone number, the copy email address, the legal address, the
     * shipping address and the default language, as they are saved. The name and the streets are given in the
     * current
     * language.
     *
     * @return GeneralGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(GeneralGetRequest $request): GeneralGetResponse
    {
        return new GeneralGetResponse($this->client->request('/Wl/Business/Edit/General/General.json', $request->params(), 'GET'));
    }

    /**
     * Saves the general information of a business.
     *
     * Saves only the fields that are sent: a field that is not sent keeps its value. Nothing is saved if any of
     * the
     * sent fields is invalid, or if the business uses the shipping address after the request and its street,
     * postal
     * code or city, sent or saved, is invalid. A business that is being split from its franchise is not changed.
     * Returns the saved values, as the GET request does.
     *
     * @return GeneralPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(GeneralPostRequest $request): GeneralPostResponse
    {
        return new GeneralPostResponse($this->client->request('/Wl/Business/Edit/General/General.json', $request->params(), 'POST'));
    }
}
