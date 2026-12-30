<?php

namespace WlSdk\Wl\Reward\Prize;

use WlSdk\WlSdkClient;

/**
 * Lists the redeemable prizes of the business.
 */
class PrizeWrite
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Lists the redeemable prizes of the business.
     *
     * Returns the active prizes of the business with their settings and their descriptions, sorted by the type and
     * then
     * by the key. A prize of a type that is turned off, and a deleted prize, are left out.
     *
     * @return PrizeWriteGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(PrizeWriteGetRequest $request): PrizeWriteGetResponse
    {
        return new PrizeWriteGetResponse($this->client->request('/Wl/Reward/Prize/PrizeWrite.json', $request->params(), 'GET'));
    }

    /**
     * Adds a redeemable prize, or changes one.
     *
     * Without `k_reward_prize`, adds a prize of the type `id_reward_prize` with the sent fields; a field that is
     * not
     * sent gets its default. A type that was turned off before is turned on again with all its old prizes and
     * their
     * settings instead: the sent fields are checked, but not applied, `is_restore` is `true`, and all the old
     * prizes
     * are returned.
     *
     * With `k_reward_prize`, changes only the sent fields of that prize; the others keep their saved values. A
     * sent
     * `id_sale` that differs from the saved one removes the saved `k_promotion`; the same `id_sale` keeps it.
     *
     * Each type takes only its own fields, and an item of a prize belongs to the business and matches the kind of
     * the
     * items of the prize. Returns the saved prizes.
     *
     * @return PrizeWritePostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(PrizeWritePostRequest $request): PrizeWritePostResponse
    {
        return new PrizeWritePostResponse($this->client->request('/Wl/Reward/Prize/PrizeWrite.json', $request->params(), 'POST'));
    }

    /**
     * Deletes one prize, or turns off a type of the prizes.
     *
     * With `k_reward_prize`, deletes that prize for good, which can not be undone. With `id_reward_prize`, turns
     * off
     * all the prizes of that type and keeps their settings; POST of the same type turns them on again. Exactly one
     * of
     * the two is sent. Both give back to the clients the points of the deleted or turned off prizes that the
     * clients
     * redeemed and did not use.
     *
     * @return PrizeWriteDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(PrizeWriteDeleteRequest $request): PrizeWriteDeleteResponse
    {
        return new PrizeWriteDeleteResponse($this->client->request('/Wl/Reward/Prize/PrizeWrite.json', $request->params(), 'DELETE'));
    }
}
