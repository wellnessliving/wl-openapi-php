<?php

namespace WlSdk\Core\WebSocket;

class SubscribePostResponseMessageBroadcastF
{
    /**
     * New information for messenger.
     *
     * @var SubscribePostResponseMessageBroadcastFData|null
     */
    public ?SubscribePostResponseMessageBroadcastFData $a_data = null;

    public function __construct(array $data)
    {
        $this->a_data = isset($data['a_data']) ? new SubscribePostResponseMessageBroadcastFData((array)$data['a_data']) : null;
    }
}
