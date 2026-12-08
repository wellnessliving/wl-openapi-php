<?php

namespace WlSdk\Wl\Mail\Pattern\Edit;

use WlSdk\WlSdkClient;

/**
 * Lists the default notifications of a business on one page.
 */
class MailPatternChannelList
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Lists the default notifications of a business on one page.
     *
     * Every item gives the notification type, its group, the channels that it has, and the state of the
     * notification
     * and of its channels as the list of the notifications shows it. A business that has not changed a
     * notification
     * gets the state that it sends: the system settings of the notification.
     *
     * @return MailPatternChannelListGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(MailPatternChannelListGetRequest $request): MailPatternChannelListGetResponse
    {
        return new MailPatternChannelListGetResponse($this->client->request('/Wl/Mail/Pattern/Edit/MailPatternChannelList.json', $request->params(), 'GET'));
    }
}
