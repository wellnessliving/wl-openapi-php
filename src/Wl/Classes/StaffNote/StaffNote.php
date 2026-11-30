<?php

namespace WlSdk\Wl\Classes\StaffNote;

use WlSdk\WlSdkClient;

/**
 * Returns the note a session shows.
 */
class StaffNote
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the note a session shows.
     *
     * Requires attendance access to the business and location. An own note, including an empty one, takes
     * precedence
     * over the live class default. Notes are never available through client attendance tokens.
     *
     * @return StaffNoteGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(StaffNoteGetRequest $request): StaffNoteGetResponse
    {
        return new StaffNoteGetResponse($this->client->request('/Wl/Classes/StaffNote/StaffNote.json', $request->params(), 'GET'));
    }

    /**
     * Saves the note of a session.
     *
     * Requires permission to edit sessions and attendance access. Accepts up to 600 visible Unicode characters.
     * Clearing an existing note saves an empty override; changing the class default does not replace that
     * override.
     *
     * @return StaffNotePostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(StaffNotePostRequest $request): StaffNotePostResponse
    {
        return new StaffNotePostResponse($this->client->request('/Wl/Classes/StaffNote/StaffNote.json', $request->params(), 'POST'));
    }

    /**
     * Drops the note of a session.
     *
     * Deletes only the note of the session, an emptied one too, so that the session shows the note of its schedule
     * or
     * of its class again. The schedule, its note and the default note of the class do not change. A session
     * without a
     * note of its own is left as it is. Requires permission to edit sessions and attendance access. Returns the
     * note
     * that the session shows after the change, in the same fields as `get()`.
     *
     * @return StaffNoteDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(StaffNoteDeleteRequest $request): StaffNoteDeleteResponse
    {
        return new StaffNoteDeleteResponse($this->client->request('/Wl/Classes/StaffNote/StaffNote.json', $request->params(), 'DELETE'));
    }
}
