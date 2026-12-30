<?php

namespace WlSdk\Wl\Discount\Code\Edit;

use WlSdk\WlSdkClient;

/**
 * Gets information about discount.
 */
class DiscountCodeEdit
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Gets information about discount.
     *
     * Used to load the discount code editor form. Returns the full configuration of an existing discount
     * code so the staff member can review or modify it: value, date range, usage limit, which items it
     * applies to, client type restrictions, and whether it is currently active.
     *
     * @return DiscountCodeEditGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(DiscountCodeEditGetRequest $request): DiscountCodeEditGetResponse
    {
        return new DiscountCodeEditGetResponse($this->client->request('/Wl/Discount/Code/Edit/DiscountCodeEdit.json', $request->params(), 'GET'));
    }

    /**
     * Saves information about discount code or create new.
     *
     * Used to create a new discount code or update an existing one from the backend editor. Pass no
     * discount code key to create; pass an existing key to update. Returns the key of the saved code.
     *
     * An update keeps the stored value of each field that is not sent, and a create gives such a field the default
     * of
     * a new discount code. Two groups of fields go together on an update. When
     * {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$id_duration_type} is not sent, the stored
     * type is kept together with the stored
     * {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$dl_end}, {@link
     * \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$i_duration} and
     * {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$id_duration} that are not sent; when it is
     * sent, the duration and the period that
     * are not sent are `0` and the end date that is not sent is empty. When {@link
     * \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$is_login_type}
     * is not sent, the stored {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$a_login_type} and
     * {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$a_member_group} that are not sent are
     * kept, and the limit by the client types and
     * groups is on when either list is not empty; when it is sent, a list that is not sent is empty. When
     * {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$s_component} is not sent, the stored
     * {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEdit}
     * is kept if it is not sent; when it is sent, the bundles that are not sent are empty.
     *
     * Refused: {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$id_duration_type} {@link
     * \WlSdk\RsDurationTypeSid} without
     * {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$i_duration} or {@link
     * \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$id_duration}; an update that changes
     * {@link \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$is_percent} without {@link
     * \WlSdk\Wl\Discount\Code\Edit\DiscountCodeEditGetResponse::$f_value}.
     *
     * @return DiscountCodeEditPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(DiscountCodeEditPostRequest $request): DiscountCodeEditPostResponse
    {
        return new DiscountCodeEditPostResponse($this->client->request('/Wl/Discount/Code/Edit/DiscountCodeEdit.json', $request->params(), 'POST'));
    }

    /**
     * Duplicates an existing discount code.
     *
     * Used in the backend when a staff member wants to create a similar discount code without re-entering
     * all settings manually. Creates an exact copy with a new unique code string.
     *
     * @return DiscountCodeEditPutResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function put(DiscountCodeEditPutRequest $request): DiscountCodeEditPutResponse
    {
        return new DiscountCodeEditPutResponse($this->client->request('/Wl/Discount/Code/Edit/DiscountCodeEdit.json', $request->params(), 'PUT'));
    }
}
