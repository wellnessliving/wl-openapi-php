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
     *     (`RECIPIENT_MAX`);</li>
     *   <li>`staff-uid-syntax`, `staff-key-syntax`, `staff-uid-nx`, `staff-key-nx`, `staff-key-mismatch`: a key of
     * the
     *     staff member in {@link \WlSdk\Wl\Notification\Send\NotificationSend} of a notification to a staff member
     * is not a key, no
     *     staff member has it, or `k_staff` and `uid_staff` (`k_staff_old` and `uid_staff_old`) name different
     * staff
     *     members. </li>
     *   <li>`appointment-syntax`, `class-syntax`, `enrollment-syntax`, `location-syntax`, `pattern-syntax`,
     *     `pattern-live-syntax`, `resource-syntax`, `service-syntax`, `task-syntax`, `visit-syntax`: a key of a
     * record
     *     in {@link \WlSdk\Wl\Notification\Send\NotificationSend} of a notification to a staff member is not a
     * key.
     *     </li>
     *   <li>`appointment-business`, `class-business`, `enrollment-business`, `location-business`,
     * `pattern-business`,
     *     `pattern-live-business`, `resource-business`, `service-business`, `staff-business`, `task-business`,
     *     `visit-business`: the business
     *     has no record of a key in {@link \WlSdk\Wl\Notification\Send\NotificationSend} of a notification to a
     * staff member.
     *     </li>
     *   <li>`location-syntax`, `location-business`, `pattern-syntax`, `pattern-live-syntax`, `pattern-business`,
     *     `pattern-live-business`: the same for `k_location` and the keys of the pattern, `k_mail_pattern` and
     *     `k_mail_pattern_live`, in {@link \WlSdk\Wl\Notification\Send\NotificationSend} of every notification; a
     * pattern of the system
     *     passes. </li>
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
