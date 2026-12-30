<?php

namespace WlSdk\Wl\Business\Custom\Terms;

use WlSdk\WlSdkClient;

/**
 * Returns the current words of every term slot of {@link \WlSdk\Wl\Business\Custom\Terms\CustomTerms}.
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
     * Returns the current words of every term slot of {@link \WlSdk\Wl\Business\Custom\Terms\CustomTerms}.
     *
     * No access check - the terms a business picked (e.g. "Session" instead of "Class") are not sensitive, and
     * public-facing pages (the booking widget, for example) need them to render their own wording for a client
     * who is not signed in.
     *
     * Also returns {@link \WlSdk\Wl\Business\Custom\Terms\CustomTermsGetResponse::$a_rule}, the ready rules that
     * apply the terms to the English texts of a
     * client of the API, and {@link \WlSdk\Wl\Business\Custom\Terms\CustomTermsGetResponse::$s_version}, the
     * version of the words. The rules are as public as
     * the terms they are built from.
     *
     * While the business does not use its own words (it has not set them up or has turned them off), every term
     * has
     * the word of WellnessLiving, {@link \WlSdk\Wl\Business\Custom\Terms\CustomTermsGetResponse::$a_term_word} is
     * empty, and the only rules are those of Level:
     * the messages say "Belts", and WellnessLiving's word is "Levels". While the feature is off for the business,
     * there
     * are no rules.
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
     * Saves {@link \WlSdk\Wl\Business\Custom\Terms\CustomTermsGetResponse::$a_term_option} and {@link \WlSdk\Wl\Business\Custom\Terms\CustomTermsGetResponse::$a_term_word} as the custom terms of
{@link \WlSdk\Wl\Business\Custom\Terms\CustomTerms}, and puts the words in use.
     *
     * A save may post only some of the slots: the slots that are not posted keep their current words. A slot is
     * posted
     * once, in one of the two fields; a slot posted in both is accepted only with the same word. A new word typed
     * by a
     * person needs its plural; its article, if not given, is suggested by the first letter. The word of
     * {@link \WlSdk\Wl\Business\Custom\Terms\CustomTermSid} has no plural and no article: they are ignored for it.
     * A posted word that is
     * the word saved before keeps the plural and the article that are not posted. A word of the list of a term,
     * posted
     * in {@link \WlSdk\Wl\Business\Custom\Terms\CustomTermsGetResponse::$a_term_word}, is that word of the list,
     * with its own plural and article.
     *
     * Each posted slot is checked against the other posted slots and against the current terms of the business
     * (the
     * saved words, and the platform words of the slots that were never saved): two terms may not share a word,
     * compared without the case, except Appointment and Class, Staff and Instructor, and the "Enroll now" button
     * with
     * any term.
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
