<?php

namespace WlSdk\Wl\Business\Edit\Mail;

use WlSdk\WlSdkClient;

/**
 * Returns the email settings of a business.
 */
class MailSetting
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the email settings of a business.
     *
     * Returns the sender name, the reply-to email address, the email signature in the current language, and the
     * sender address on the email domain of the business with the name of that domain. The values are returned as
     * they are saved: an empty sender name or an empty signature stays empty.
     *
     * @return MailSettingGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(MailSettingGetRequest $request): MailSettingGetResponse
    {
        return new MailSettingGetResponse($this->client->request('/Wl/Business/Edit/Mail/MailSetting.json', $request->params(), 'GET'));
    }

    /**
     * Saves the email settings of a business.
     *
     * Saves only the properties that are sent: a property that is not sent keeps its value. Nothing is saved if
     * any
     * of the sent properties is invalid. If the reply-to email address was verified, or was being verified, a new
     * address ends that verification, and the new address has to be verified again. Returns the saved values, as
     * the
     * GET request does.
     *
     * @return MailSettingPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(MailSettingPostRequest $request): MailSettingPostResponse
    {
        return new MailSettingPostResponse($this->client->request('/Wl/Business/Edit/Mail/MailSetting.json', $request->params(), 'POST'));
    }
}
