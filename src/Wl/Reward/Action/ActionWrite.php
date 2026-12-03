<?php

namespace WlSdk\Wl\Reward\Action;

use WlSdk\WlSdkClient;

/**
 * Updates configuration fields for the specified reward action.
 */
class ActionWrite
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Updates configuration fields for the specified reward action.
     *
     * Accepts changes to fields such as auto-renewal flag, point cap, point value, and linked promotions, and
     * persists only the provided fields while logging the changes. The title of a custom rule and whether the
     * clients
     * see it are changed for a custom rule alone.
     *
     * @return ActionWritePostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(ActionWritePostRequest $request): ActionWritePostResponse
    {
        return new ActionWritePostResponse($this->client->request('/Wl/Reward/Action/ActionWrite.json', $request->params(), 'POST'));
    }

    /**
     * Turns on a type of the rules of the points in the business.
     *
     * Creates a rule of the type with its default settings. A type that was turned off before is restored with all
     * its old rules and their settings instead, and the keys of all of them are returned. A type that may have
     * several
     * rules gets one more rule each time. A custom rule is created in the category that is sent. A type that
     * belongs to
     * a service, such as visits of classes, is refused when that service is turned off in the business.
     *
     * @return ActionWritePutResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function put(ActionWritePutRequest $request): ActionWritePutResponse
    {
        return new ActionWritePutResponse($this->client->request('/Wl/Reward/Action/ActionWrite.json', $request->params(), 'PUT'));
    }

    /**
     * Deletes one rule of the points, or turns off a type of the rules.
     *
     * With `k_reward_action`, deletes that rule together with the points that the clients earned by it, which can
     * not
     * be undone, and returns how many records of the points, how many points and how many clients were removed.
     * Only
     * a rule of a type that may have several rules is deleted.
     *
     * With `id_reward_score`, turns off all the rules of that type (of the given category for a custom rule) and
     * keeps
     * their settings and the earned points; PUT of the same type turns them on again.
     *
     * Exactly one of `k_reward_action` and `id_reward_score` is sent.
     *
     * @return ActionWriteDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(ActionWriteDeleteRequest $request): ActionWriteDeleteResponse
    {
        return new ActionWriteDeleteResponse($this->client->request('/Wl/Reward/Action/ActionWrite.json', $request->params(), 'DELETE'));
    }
}
