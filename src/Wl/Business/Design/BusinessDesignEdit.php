<?php

namespace WlSdk\Wl\Business\Design;

use WlSdk\WlSdkClient;

/**
 * Saves the design of the Client Web App of the business.
 */
class BusinessDesignEdit
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Saves the design of the Client Web App of the business.
     *
     * Only the fields that are sent are changed: a field that is not sent, or is `null`, keeps the value that the
     * business has. The checks are the ones of the page "Client Web App" of the setup of the business: besides the
     * format of each field, the position of the logo must fit the layout, every website domain must be a valid
     * domain
     * name, the crop of an uploaded image must fit the image, and a container of Google Tag Manager must be
     * published.
     * A stored value that does not pass these checks has to be sent anew. The result holds the whole design after
     * the
     * change, under the names that {@link \WlSdk\Wl\Business\Design\BusinessDesign} uses. The current user needs
     * the privilege to edit the
     * design of the Client Web App in the business.
     *
     * @return BusinessDesignEditPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(BusinessDesignEditPostRequest $request): BusinessDesignEditPostResponse
    {
        return new BusinessDesignEditPostResponse($this->client->request('/Wl/Business/Design/BusinessDesignEdit.json', $request->params(), 'POST'));
    }
}
