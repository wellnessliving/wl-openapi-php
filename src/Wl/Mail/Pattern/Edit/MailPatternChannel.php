<?php

namespace WlSdk\Wl\Mail\Pattern\Edit;

use WlSdk\WlSdkClient;

/**
 * Turns a default notification of a business, or one of its channels, on or off.
 */
class MailPatternChannel
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Turns a default notification of a business, or one of its channels, on or off.
     *
     * Changes one setting: the whole notification or one channel. The other channels stay as they are stored. A
     * channel changed while the whole notification is off stays shown off until the notification is turned on.
     * A request that does not change the stored setting saves nothing and returns the state.
     *
     * Turning the SMS channel on may need a confirmation of the user, see `is_sms_need_attention`.
     *
     * Returns the state of the notification as the list of the notifications shows it.
     *
     * @return MailPatternChannelPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(MailPatternChannelPostRequest $request): MailPatternChannelPostResponse
    {
        return new MailPatternChannelPostResponse($this->client->request('/Wl/Mail/Pattern/Edit/MailPatternChannel.json', $request->params(), 'POST'));
    }
}
