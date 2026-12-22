<?php

namespace WlSdk\Wl\Contact\Member\History;

/**
 * Response from GET
 */
class MessageListGetResponse
{
    /**
     * Messages of the requested page, the newest first.
     *
     * @var MessageListGetResponseMessage[]|null
     */
    public ?array $a_message = null;

    /**
     * Number of the messages of the period, the page not applied.
     *
     * A client knows by it how many pages the list has, see `PAGE_SIZE`. `0` while the client
     * has no messages in the period. The history of one channel is read up to 40000 messages, the newest first, so
     * a
     * longer history is cut: the count is the number of the messages read, and the older messages of that channel
     * are
     * not listed.
     *
     * @var int|null
     */
    public ?int $i_count = null;

    public function __construct(array $data)
    {
        $this->a_message = isset($data['a_message']) ? array_map(static fn ($item) => new MessageListGetResponseMessage((array)$item), (array)$data['a_message']) : null;
        $this->i_count = isset($data['i_count']) ? (int)$data['i_count'] : null;
    }
}
