<?php

namespace WlSdk\Core\WebSocket;

class SubscribePostResponseMessageBroadcast32
{
    /**
     * An array with information about dialog:
     *
     * @var SubscribePostResponseMessageBroadcast32Info|null
     */
    public ?SubscribePostResponseMessageBroadcast32Info $a_info = null;

    /**
     * The time in UNIX format when socket message was sent.
     *
     * @var int|null
     */
    public ?int $tl_send = null;

    public function __construct(array $data)
    {
        $this->a_info = isset($data['a_info']) ? new SubscribePostResponseMessageBroadcast32Info((array)$data['a_info']) : null;
        $this->tl_send = isset($data['tl_send']) ? (int)$data['tl_send'] : null;
    }
}
