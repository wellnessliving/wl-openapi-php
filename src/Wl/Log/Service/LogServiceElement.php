<?php

namespace WlSdk\Wl\Log\Service;

use WlSdk\WlSdkClient;

/**
 * Adds an entry to Edit Log.
 */
class LogServiceElement
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Adds an entry to Edit Log.
     *
     * Adds an entry of Edit Log about a change of an entity of a microservice: the title, the old and the new
     * values of
     * the fields. The fields that the entry uses are described in the request and are stored for the log class.
     * This is a restricted functionality, available to the applications of the microservices only.
     *
     * @return LogServiceElementPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(LogServiceElementPostRequest $request): LogServiceElementPostResponse
    {
        return new LogServiceElementPostResponse($this->client->request('/Wl/Log/Service/LogServiceElement.json', $request->params(), 'POST'));
    }
}
