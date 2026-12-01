<?php

namespace WlSdk\Wl\Skin\Application;

use WlSdk\WlSdkClient;

/**
 * Returns the application customisation skin data for the given business.
 */
class Skin
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the application customisation skin data for the given business.
     *
     * Returns the full set of White Label Achieve app customization settings (colors, logos, fonts,
     * and other branding options) for the given business, along with a flag indicating whether
     * the business account has an active paid customization subscription.
     *
     * @return SkinGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(SkinGetRequest $request): SkinGetResponse
    {
        return new SkinGetResponse($this->client->request('/Wl/Skin/Application/Skin.json', $request->params(), 'GET'));
    }

    /**
     * Saves the given values of the client application skin of the business.
     *
     * Changes the given elements of the White Label Achieve app customization of the business and keeps the other
     * elements as they are. The answer is the answer of `get()`, except that {@link
     * \WlSdk\Wl\Skin\Application\SkinGetResponse::$a_skin}
     * is the skin of the business just saved.
     *
     * The values of the sign-in screen and the URLs of the application in the stores may be changed by a
     * `WellnessLiving` administrator only. Images are not saved here: they are uploaded by their own APIs.
     *
     * Where the business has a White Label plan and the URLs of its application in both stores are set, a change
     * of
     * the name, the icon or the splash screen of the application bills the customization fee. Such a change is
     * refused
     * unless {@link \WlSdk\Wl\Skin\Application\Skin} is `true`; the error names the fee.
     *
     * @return SkinPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(SkinPostRequest $request): SkinPostResponse
    {
        return new SkinPostResponse($this->client->request('/Wl/Skin/Application/Skin.json', $request->params(), 'POST'));
    }

    /**
     * Reset customisation form of client application.
     *
     * Resets the Achieve app customization skin to default values for the given business.
     * If billing is required for the reset, a confirmation flag must be provided, and a
     * customization fee may be scheduled.
     *
     * @return SkinDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(SkinDeleteRequest $request): SkinDeleteResponse
    {
        return new SkinDeleteResponse($this->client->request('/Wl/Skin/Application/Skin.json', $request->params(), 'DELETE'));
    }
}
