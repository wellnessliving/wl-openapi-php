<?php

namespace WlSdk\Wl\Notification\Send;

use WlSdk\WlSdkClient;

/**
 * Schedules or immediately sends a notification to clients of the specified business or location, or to its staff
 * members when the notification is meant for them and {@link \WlSdk\Wl\Notification\Send\NotificationSend} is empty.
 */
class NotificationSend
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Schedules or immediately sends a notification to clients of the specified business or location, or to its staff
members when the notification is meant for them and {@link \WlSdk\Wl\Notification\Send\NotificationSend} is empty.
     *
     * Validates the business, optional location, and notification ID, then either dispatches the notification
     * immediately or schedules it at the UTC date and time provided in `$dtu_send` (must be within 7 days).
     * Optionally restricts recipients to specific UIDs via `$s_uid`. Requires the `rs.profile` privilege.
     *
     * <p>Besides, API returns an error (`sid_exception`) when:</p>
     * <ul>
     *   <li>`uid-conflict`: {@link \WlSdk\Wl\Notification\Send\NotificationSend} is empty, but {@link
     * \WlSdk\Wl\Notification\Send\NotificationSend} has
     *     `uid`;</li>
     *   <li>`notification-unavailable`: the notification cannot be sent for the business (it is disabled, the
     * business
     *     is a lost customer, or no delivery channel works);</li>
     *   <li>`recipient-empty`: {@link \WlSdk\Wl\Notification\Send\NotificationSend} is empty and the business or
     * location has no active
     *     clients, or no active staff members for a notification that is meant for staff members;</li>
     *   <li>`recipient-invalid`: a UID of {@link \WlSdk\Wl\Notification\Send\NotificationSend} is not an active
     * client of the business;
     *   </li>
     *   <li>`recipient-syntax`: a UID of {@link \WlSdk\Wl\Notification\Send\NotificationSend} is not a key;</li>
     *   <li>`recipient-many`: {@link \WlSdk\Wl\Notification\Send\NotificationSend} has more than 1000 UIDs
     *     (`RECIPIENT_MAX`).</li>
     * </ul>
     *
     * @return NotificationSendPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(NotificationSendPostRequest $request): NotificationSendPostResponse
    {
        return new NotificationSendPostResponse($this->client->request('/Wl/Notification/Send/NotificationSend.json', $request->params(), 'POST'));
    }
}
