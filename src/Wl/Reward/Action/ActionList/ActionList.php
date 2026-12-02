<?php

namespace WlSdk\Wl\Reward\Action\ActionList;

use WlSdk\WlSdkClient;

/**
 * Retrieves the reward rules of the business with their settings.
 */
class ActionList
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Retrieves the reward rules of the business with their settings.
     *
     * Lists the rules that the staff page of the rewards shows: a removed rule, a rule of a type that is hidden or
     * whose service is turned off in the business, and a rule of a type without a default category that lies in no
     * category of the business are left out. Rules with `0` points are listed. The list does not depend on whether
     * the
     * reward program of the business is turned on. Requires the privilege to manage the reward points.
     *
     * @return ActionListGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(ActionListGetRequest $request): ActionListGetResponse
    {
        return new ActionListGetResponse($this->client->request('/Wl/Reward/Action/ActionList/ActionList.json', $request->params(), 'GET'));
    }
}
