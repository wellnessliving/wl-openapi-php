<?php

namespace WlSdk\Wl\Business\Skin;

use WlSdk\WlSdkClient;

/**
 * Returns the look of the staff back office of the business.
 */
class BusinessSkinEdit
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the look of the staff back office of the business.
     *
     * Every field of the result has a value: a setting that the business has never changed comes with its default
     * value. The current user needs access to the business and the privilege to edit the look of the staff back
     * office.
     *
     * @return BusinessSkinEditGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(BusinessSkinEditGetRequest $request): BusinessSkinEditGetResponse
    {
        return new BusinessSkinEditGetResponse($this->client->request('/Wl/Business/Skin/BusinessSkinEdit.json', $request->params(), 'GET'));
    }

    /**
     * Saves the look of the staff back office of the business.
     *
     * Only the fields that are sent are changed: a field that is not sent, or is `null`, keeps the value that the
     * business has, and a request that sends no field changes nothing. The result holds the whole look after the
     * change, the same fields that `get()` returns. The current user needs access to the
     * business and the privilege to edit the look of the staff back office, and the plan of the business must
     * include the setting of the look.
     *
     * @return BusinessSkinEditPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(BusinessSkinEditPostRequest $request): BusinessSkinEditPostResponse
    {
        return new BusinessSkinEditPostResponse($this->client->request('/Wl/Business/Skin/BusinessSkinEdit.json', $request->params(), 'POST'));
    }
}
