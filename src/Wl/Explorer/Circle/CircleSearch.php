<?php

namespace WlSdk\Wl\Explorer\Circle;

use WlSdk\WlSdkClient;

/**
 * Gives a `FitCircle` search of the signed-in member and its pod.
 */
class CircleSearch
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Gives a `FitCircle` search of the signed-in member and its pod.
     *
     * Without {@link \WlSdk\Wl\Explorer\Circle\CircleSearchPostResponse::$k_circle_search} it gives the latest
     * search of the member and the pod in which
     * the member holds a seat; so the application also finds a search that the system started by itself, whose key
     * it
     * never got. With the key, it gives that search and the pod of the seat that this search got.
     *
     * @return CircleSearchGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(CircleSearchGetRequest $request): CircleSearchGetResponse
    {
        return new CircleSearchGetResponse($this->client->request('/Wl/Explorer/Circle/CircleSearch.json', $request->params(), 'GET'));
    }

    /**
     * Starts a `FitCircle` search of the signed-in member.
     *
     * The search is made from the saved profile of `FitCircle` of the member, its matching is queued, and its key
     * is
     * returned in {@link \WlSdk\Wl\Explorer\Circle\CircleSearchPostResponse::$k_circle_search}. A POST from a
     * booked pod is "Match me again": it holds the
     * booked class until the member books the class of the new pod, and that booking cancels the held one with the
     * normal cancellation window. `a_pod.is_held_late` of GET tells whether that cancel would be late now.
     *
     * @return CircleSearchPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(CircleSearchPostRequest $request): CircleSearchPostResponse
    {
        return new CircleSearchPostResponse($this->client->request('/Wl/Explorer/Circle/CircleSearch.json', $request->params(), 'POST'));
    }
}
