<?php

namespace WlSdk\Core\WebSocket;

class SubscribePostResponseMessageBroadcastO
{
    /**
     * New data of changes schedule item:
     *
     * @var SubscribePostResponseMessageBroadcastOVisit|null
     */
    public ?SubscribePostResponseMessageBroadcastOVisit $a_visit = null;

    public function __construct(array $data)
    {
        $this->a_visit = isset($data['a_visit']) ? new SubscribePostResponseMessageBroadcastOVisit((array)$data['a_visit']) : null;
    }
}
