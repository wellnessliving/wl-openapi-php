<?php

namespace WlSdk\Wl\Business\Custom\Terms;

use WlSdk\WlSdkClient;

/**
 * Returns the current value of every term slot of {@link \WlSdk\Wl\Business\Custom\Terms\CustomTerms}.
 */
class CustomTerms
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the current value of every term slot of {@link \WlSdk\Wl\Business\Custom\Terms\CustomTerms}.
     *
     * No access check - the terms a business picked (e.g. "Session" instead of "Class") are not sensitive, and
     * public-facing pages (the booking widget, for example) need them to render their own wording for a client
     * who is not signed in.
     *
     * Also returns {@link \WlSdk\Wl\Business\Custom\Terms\CustomTermsGetResponse::$a_rule}, the ready rules that
     * apply the terms to the English texts of a
     * client of the API. The rules are as public as the terms they are built from.
     *
     * While the feature is disabled for the business, the saved terms (the preset of its business type is saved at
     * the creation of the business whether the feature is on or not) are not shown: every term has the platform
     * option, and there are no rules.
     *
     * @return CustomTermsGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(CustomTermsGetRequest $request): CustomTermsGetResponse
    {
        return new CustomTermsGetResponse($this->client->request('/Wl/Business/Custom/Terms/CustomTerms.json', $request->params(), 'GET'));
    }

    /**
     * Saves {@link \WlSdk\Wl\Business\Custom\Terms\CustomTermsGetResponse::$a_term_option} as the custom terms of {@link \WlSdk\Wl\Business\Custom\Terms\CustomTerms}.
     *
     * Validates every posted term slot and its selected option, then writes. A save may post only some of the
     * slots:
     * the slots that are not posted keep their current words. Each posted slot is checked against the other posted
     * slots and against the current terms of the business (the saved words, and the platform words of the slots
     * that were never saved): two terms may not share a word, except {@link
     * \WlSdk\Wl\Business\Custom\Terms\CustomTermSid} and
     * {@link \WlSdk\Wl\Business\Custom\Terms\CustomTermSid}.
     *
     * @return CustomTermsPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(CustomTermsPostRequest $request): CustomTermsPostResponse
    {
        return new CustomTermsPostResponse($this->client->request('/Wl/Business/Custom/Terms/CustomTerms.json', $request->params(), 'POST'));
    }
}
