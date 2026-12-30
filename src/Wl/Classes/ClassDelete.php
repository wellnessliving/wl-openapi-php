<?php

namespace WlSdk\Wl\Classes;

use WlSdk\WlSdkClient;

/**
 * Deletes a class or an event.
 */
class ClassDelete
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Deletes a class or an event.
     *
     * The class or the event and all its schedules are marked as removed, the reward prizes that give it for free
     * are
     * removed, the points of the clients who claimed such a prize are returned, and the staff notes of the class,
     * its
     * schedules and its sessions are deleted. No client is emailed. The delete is refused while any visit of the
     * class
     * or the event (a booking or a place on the wait list) is not cancelled. A class or an event that is already
     * deleted is refused as one that does not exist, so a repeated call deletes nothing. Returns what the delete
     * removed or changed.
     *
     * @return ClassDeleteDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(ClassDeleteDeleteRequest $request): ClassDeleteDeleteResponse
    {
        return new ClassDeleteDeleteResponse($this->client->request('/Wl/Classes/ClassDelete.json', $request->params(), 'DELETE'));
    }
}
