<?php

namespace WlSdk\Core\WebSocket;

class SubscribePostResponseMessageBroadcast28
{
    /**
     * New data of changes schedule item:
     *
     * @var SubscribePostResponseMessageBroadcast28Visit|null
     */
    public ?SubscribePostResponseMessageBroadcast28Visit $a_visit = null;

    public function __construct(array $data)
    {
        $this->a_visit = isset($data['a_visit']) ? new SubscribePostResponseMessageBroadcast28Visit((array)$data['a_visit']) : null;
    }
}
