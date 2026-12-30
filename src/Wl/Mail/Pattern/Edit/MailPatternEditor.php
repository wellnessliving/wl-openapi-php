<?php

namespace WlSdk\Wl\Mail\Pattern\Edit;

use WlSdk\WlSdkClient;

/**
 * Reads the template of one notification of a business.
 */
class MailPatternEditor
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Reads the template of one notification of a business.
     *
     * Returns every field that a POST request changes, as the template stores it. When the business has no
     * template
     * of its own, the result holds the template that the business uses now: the template of the system or the
     * default
     * one, with the name and the address of the business as the sender.
     *
     * A notification type that may have several templates in one business is read by the key of one of them. The
     * caller is a system administrator, or a staff member of the business with the privilege to manage the emails
     * of
     * the marketing.
     *
     * @return MailPatternEditorGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(MailPatternEditorGetRequest $request): MailPatternEditorGetResponse
    {
        return new MailPatternEditorGetResponse($this->client->request('/Wl/Mail/Pattern/Edit/MailPatternEditor.json', $request->params(), 'GET'));
    }

    /**
     * Changes the template of one notification of a business.
     *
     * A field that is not sent, or is `null`, keeps its stored value. The checks are the ones of the editor of the
     * templates: the subject, the HTML, the SMS and the push notification that are turned on must not be empty,
     * the
     * texts must fit their limits, the delay and the settings must be valid for the notification type, and the
     * client
     * types and the client groups must be of the business. A field that the notification type does not have is
     * refused.
     *
     * When the business has no template of its own, the template is created from the template that the business
     * uses
     * now. A template of the system of a notification type that may have several templates is copied for the
     * business.
     * The result holds the saved template.
     *
     * The business needs a paid plan of the level Standard or higher, and it must not be in its trial. The caller
     * is a
     * system administrator, or a staff member of the business with the privilege to manage the emails of the
     * marketing.
     *
     * @return MailPatternEditorPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(MailPatternEditorPostRequest $request): MailPatternEditorPostResponse
    {
        return new MailPatternEditorPostResponse($this->client->request('/Wl/Mail/Pattern/Edit/MailPatternEditor.json', $request->params(), 'POST'));
    }
}
