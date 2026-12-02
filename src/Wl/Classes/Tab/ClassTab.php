<?php

namespace WlSdk\Wl\Classes\Tab;

use WlSdk\WlSdkClient;

/**
 * Edits or creates new tab.
 */
class ClassTab
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Edits or creates new tab.
     *
     * Creates a tab of the Book Now page of the business, or edits the tab given in `k_class_tab`. An appointment
     * tab
     * and an asset tab may show one category only. The user must have the privilege to edit tabs of the business.
     *
     * @return ClassTabPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(ClassTabPostRequest $request): ClassTabPostResponse
    {
        return new ClassTabPostResponse($this->client->request('/Wl/Classes/Tab/ClassTab.json', $request->params(), 'POST'));
    }

    /**
     * Hides the tab.
     *
     * Hides the tab of the business, so that the Book Now page does not show it any more. A default tab can not be
     * hidden. The user must have the privilege to edit tabs of the business.
     *
     * @return ClassTabDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(ClassTabDeleteRequest $request): ClassTabDeleteResponse
    {
        return new ClassTabDeleteResponse($this->client->request('/Wl/Classes/Tab/ClassTab.json', $request->params(), 'DELETE'));
    }
}
