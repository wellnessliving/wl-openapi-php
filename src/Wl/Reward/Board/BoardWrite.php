<?php

namespace WlSdk\Wl\Reward\Board;

use WlSdk\WlSdkClient;

/**
 * Creates a custom leaderboard, or changes an existing one.
 */
class BoardWrite
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Creates a custom leaderboard, or changes an existing one.
     *
     * Without the key of a leaderboard, a new leaderboard is created: the title and both dates are required, and
     * the
     * new leaderboard is turned on unless `is_active` says otherwise. With the key, only the sent fields are
     * changed
     * and the others keep their saved values, so the same call turns a leaderboard on or off by `is_active` alone.
     * The
     * title is saved in the language of the request. The first day of the leaderboard may not be later than its
     * last
     * day, whether the dates are sent or saved. Returns the leaderboard as it is saved.
     *
     * @return BoardWritePostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(BoardWritePostRequest $request): BoardWritePostResponse
    {
        return new BoardWritePostResponse($this->client->request('/Wl/Reward/Board/BoardWrite.json', $request->params(), 'POST'));
    }

    /**
     * Removes a custom leaderboard.
     *
     * Removes the leaderboard and its titles in all the languages for good: a removed leaderboard can not be
     * restored.
     * The points of the clients are not changed.
     *
     * @return BoardWriteDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(BoardWriteDeleteRequest $request): BoardWriteDeleteResponse
    {
        return new BoardWriteDeleteResponse($this->client->request('/Wl/Reward/Board/BoardWrite.json', $request->params(), 'DELETE'));
    }
}
