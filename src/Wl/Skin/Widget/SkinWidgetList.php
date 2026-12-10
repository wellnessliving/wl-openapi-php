<?php

namespace WlSdk\Wl\Skin\Widget;

use WlSdk\WlSdkClient;

/**
 * Returns widget skins grouped by widget type for the given business.
 */
class SkinWidgetList
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns widget skins grouped by widget type for the given business.
     *
     * Returns all configured widget skins for the business, organized by widget type. Used to
     * populate the widget management list so administrators can select and edit existing skins.
     *
     * The ID of a widget in the widget service, `s_foreign_id` of {@link
     * \WlSdk\Wl\Skin\Widget\SkinWidgetListGetResponse::$a_widget_skin}, is
     * returned only to a `WellnessLiving` administrator and to a staff member of the business who may view or edit
     * its widgets ({@link \WlSdk\Wl\Privilege\PrivilegeSid} or {@link \WlSdk\Wl\Privilege\PrivilegeSid}).
     * Every other caller gets the same list with an empty string in that key.
     *
     * @return SkinWidgetListGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(SkinWidgetListGetRequest $request): SkinWidgetListGetResponse
    {
        return new SkinWidgetListGetResponse($this->client->request('/Wl/Skin/Widget/SkinWidgetList.json', $request->params(), 'GET'));
    }
}
