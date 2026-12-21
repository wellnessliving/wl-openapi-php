<?php

namespace WlSdk\Core\WebSocket;

class SubscribePostResponseMessageBroadcastX
{
    /**
     * New data of changes schedule item:
     *
     * @var SubscribePostResponseMessageBroadcastXVisit|null
     */
    public ?SubscribePostResponseMessageBroadcastXVisit $a_visit = null;

    public function __construct(array $data)
    {
        $this->a_visit = isset($data['a_visit']) ? new SubscribePostResponseMessageBroadcastXVisit((array)$data['a_visit']) : null;
    }
}
