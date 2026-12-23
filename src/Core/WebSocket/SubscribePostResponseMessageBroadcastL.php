<?php

namespace WlSdk\Core\WebSocket;

class SubscribePostResponseMessageBroadcastL
{
    /**
     * New data of changes schedule item:
     *
     * @var SubscribePostResponseMessageBroadcastLVisit|null
     */
    public ?SubscribePostResponseMessageBroadcastLVisit $a_visit = null;

    public function __construct(array $data)
    {
        $this->a_visit = isset($data['a_visit']) ? new SubscribePostResponseMessageBroadcastLVisit((array)$data['a_visit']) : null;
    }
}
