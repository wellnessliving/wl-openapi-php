<?php

namespace WlSdk\Wl\Mail;

use WlSdk\WlSdkClient;

/**
 * Sends email.
 */
class SendMail
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Sends email.
     *
     * Validates the recipient address, business email, subject, and HTML content, then saves the email pattern
     * and dispatches the message to the specified recipient. Rate limiting is applied per hour and per minute.
     *
     * The keys of the staff member in the data of a mail to a staff member are checked: the API returns
     * `staff-uid-syntax` or `staff-key-syntax` for a value that is not a key, `staff-uid-nx` or `staff-key-nx` for
     * a key
     * that no staff member has, and `staff-key-mismatch` for `k_staff` and `uid_staff` (`k_staff_old` and
     * `uid_staff_old`) of different staff members.
     *
     * The keys of the records in the data of a mail to a staff member are checked to belong to the business of the
     * request: the API returns `appointment-syntax`, `class-syntax`, `enrollment-syntax`, `location-syntax`,
     * `pattern-syntax`, `resource-syntax`, `service-syntax`, `task-syntax` or `visit-syntax` for a value that is
     * not a
     * key, and `appointment-business`, `class-business`, `enrollment-business`, `location-business`,
     * `pattern-business`, `resource-business`, `service-business`, `staff-business`, `task-business` or
     * `visit-business` for a key that the business has no record of. The keys `k_location` and `k_mail_pattern`
     * are
     * checked so in the data of every mail (`location-syntax`, `location-business`, `pattern-syntax`,
     * `pattern-business`), and a pattern of the system passes; `k_mail_pattern_live` of the data is dropped, not
     * checked, since the API sets its own.
     *
     * @return SendMailPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(SendMailPostRequest $request): SendMailPostResponse
    {
        return new SendMailPostResponse($this->client->request('/Wl/Mail/SendMail.json', $request->params(), 'POST'));
    }
}
