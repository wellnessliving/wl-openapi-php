<?php

namespace WlSdk\Core\WebSocket;

class SubscribePostResponseMessageBroadcastFData
{
    /**
     * Message information:
     *
     * @var SubscribePostResponseMessageBroadcastFDataMessage|null
     */
    public ?SubscribePostResponseMessageBroadcastFDataMessage $message = null;

    /**
     * User's information:
     *
     * @var SubscribePostResponseMessageBroadcastFDataUserProfile|null
     */
    public ?SubscribePostResponseMessageBroadcastFDataUserProfile $user_profile = null;

    public function __construct(array $data)
    {
        $this->message = isset($data['message']) ? new SubscribePostResponseMessageBroadcastFDataMessage((array)$data['message']) : null;
        $this->user_profile = isset($data['user_profile']) ? new SubscribePostResponseMessageBroadcastFDataUserProfile((array)$data['user_profile']) : null;
    }
}
