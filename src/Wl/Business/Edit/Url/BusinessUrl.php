<?php

namespace WlSdk\Wl\Business\Edit\Url;

use WlSdk\WlSdkClient;

/**
 * Returns the URLs of a business.
 */
class BusinessUrl
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the URLs of a business.
     *
     * Returns the Custom URL of the business and the links to its website, Facebook, Instagram, `LinkedIn`,
     * Twitter (X)
     * and YouTube pages, as they are saved. A value that is not set is an empty string.
     *
     * @return BusinessUrlGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(BusinessUrlGetRequest $request): BusinessUrlGetResponse
    {
        return new BusinessUrlGetResponse($this->client->request('/Wl/Business/Edit/Url/BusinessUrl.json', $request->params(), 'GET'));
    }

    /**
     * Saves the URLs of a business.
     *
     * Saves only the fields that are sent: a field that is not sent keeps its value. Nothing is saved if any of
     * the
     * sent fields is invalid. Returns the saved values, as the GET request does.
     *
     * @return BusinessUrlPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(BusinessUrlPostRequest $request): BusinessUrlPostResponse
    {
        return new BusinessUrlPostResponse($this->client->request('/Wl/Business/Edit/Url/BusinessUrl.json', $request->params(), 'POST'));
    }
}
