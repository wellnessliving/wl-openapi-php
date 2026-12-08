<?php

namespace WlSdk\Wl\Contact\Member\History;

use WlSdk\WlSdkClient;

/**
 * Lists the messages that the business sent to the client in the period.
 */
class MessageList
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Lists the messages that the business sent to the client in the period.
     *
     * The list is paged: a page holds `PAGE_SIZE` messages, and the page with the number
     * {@link \WlSdk\Wl\Contact\Member\History\MessageList} is returned, the newest messages first. The messages of
     * the same moment are
     * ordered by the channel. The current user must be a staff member of the business who may see the client
     * report or the profile of the client.
     *
     * @return MessageListGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(MessageListGetRequest $request): MessageListGetResponse
    {
        return new MessageListGetResponse($this->client->request('/Wl/Contact/Member/History/MessageList.json', $request->params(), 'GET'));
    }
}
