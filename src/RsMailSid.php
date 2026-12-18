<?php

namespace WlSdk;

/**
 * Mail types.
 *
 * <h2>How to add a new e-mail type</h2>
 * <ol>
 *   <li>Select a new for a new e-mail. Add a constant in `RsMailSid`.</li>
 *   <li></li>
 * </ol>
 *
 * Pay attention that all `\MailPrioritySid` must start with backslash.
 *
 * Last used ID: 240.
 *
 * Values:
 * - 220 (`ABANDONED_CHECKOUT`): Sent when a client abandons a checkout (used in automations).
 * - 206 (`AI_LINK_BOOK`): Sent by CASSI phone agent, when client requests a booking url.
 * - 207 (`AI_LINK_PURCHASE`): Sent by CASSI phone agent, when client requests a purchase url.
 * - 71 (`APPOINTMENT_APPROVE_STAFF`): Appointment approved by staff.
 * - 198 (`APPOINTMENT_BOOKED_AI`): Sent when the AI Agent successfully books an appointment.
 * - 33 (`APPOINTMENT_CANCEL_EARLY_USER`): Appointment Cancelled by Client - Early.
 * - 35 (`APPOINTMENT_CANCEL_LATE_USER`): Appointment Cancelled by Client - Late.
 * - 32 (`APPOINTMENT_CANCEL_STAFF`): Appointment Cancelled Notification - Staff.
 * - 80 (`APPOINTMENT_CANCEL_STAFF_USER`): Sends to the client when appointment has been cancelled by staff.
 * - 114 (`APPOINTMENT_CHANGE_GENERAL_CLIENT`): Sends to the clients when appointment information has been changed.
 * - 113 (`APPOINTMENT_CHANGE_GENERAL_STAFF`): Sends to the staff members when appointment information has been
 * changed.
 * - 36 (`APPOINTMENT_CHANGE_STAFF`): Appointment Change Notification - Staff.
 * - 37 (`APPOINTMENT_CHANGE_USER`): Appointment Change Notification - Client.
 * - 31 (`APPOINTMENT_CREATE_STAFF`): New Appointment Notification - Staff.
 * - 30 (`APPOINTMENT_CREATE_USER`): Appointment Confirmation.
 * - 211 (`APPOINTMENT_CREATE_USER_MULTIPLE`): Multiple Appointment Confirmation (Client).
 * - 189 (`APPOINTMENT_PAY_CANCEL`): Notification to a customer about an appointment that has been canceled because not
 * paid.
 * - 188 (`APPOINTMENT_PAY_PAY`): Notification to a customer about mandatory payment for an appointment.
 * - 103 (`APPOINTMENT_REPEAT_CANCEL_CLIENT`): Sends one email to a client when several sessions of one or several
 * appointments or single session of recurring
 *   appointment were canceled by staff.
 * - 105 (`APPOINTMENT_REPEAT_CANCEL_STAFF`): Sends one email to staff when several sessions of one or several
 * appointments or single session of recurring
 *   appointment were canceled.
 * - 131 (`APPOINTMENT_REPEAT_CANCEL_USER`): Sends one email to a client when several sessions of one or several
 * appointments or single session of recurring
 *   appointment were canceled by a client.
 * - 240 (`APPOINTMENT_REPEAT_ENDING_STAFF`): Sends one email to a staff member with the recurring appointment series
 * of clients whose last session comes within the
 *   number of days set in Email Send Rules, once a day at 8:00 in the time zone of the business.
 * - 239 (`APPOINTMENT_REPEAT_SKIP_STAFF`): Sends one email to a staff member with the dates of recurring appointments
 * that could not be booked and the series that
 *   stopped booking, once a day at 8:00 in the time zone of the business.
 * - 200 (`APPOINTMENT_REQUEST_AI`): Sent to staff when the AI Agent receives an appointment request.
 * - 88 (`APPOINTMENT_REQUEST_DENY`): Requested appointment has been denied.
 *
 *   Sends to the client, after staff denied requested appointment.
 * - 89 (`APPOINTMENT_REQUEST_STAFF`): Appointment has been requested.
 *
 *   Sends to the staff after client creates an appointment, that should be approved by staff.
 * - 90 (`APPOINTMENT_REQUEST_USER`): Appointment has been requested.
 *
 *   Sends to the client after client creates an appointment, that should be approved by staff.
 * - 195 (`APPOINTMENT_WAIT_REMOVE`): Appointment Wait List Cancellation
 *
 *   Sent after a client has been removed from the waiting list for an appointment.
 * - 204 (`BILLING_RELATED_QUERY`): Sent to staff when the AI Agent logs a billing or payment query.
 * - 1 (`BOOK_ADD_CLASS`): Class Booking Confirmation.
 *
 *   Sent after a client successfully books a class.
 *
 *   <h2>Acceptance test</h2>
 *   <ol>
 *     <li>Enter a business backend.</li>
 *     <li>Go to calendar ("Schedule" button in the main toolbar).</li>
 *     <li>Find a class in the future.<br />
 *       Click a number in the "Clients" column in the calendar.<br />
 *       Attendance list form will appear.</li>
 *     <li>Click "Add client into class" button in the toolbar of the form.</li>
 *     <li>Type in a login name of a client you want to send this e-mail to. Click "Search", then click "Add".</li>
 *     <li>Process tasks.</li>
 *     <li>Process cron.</li>
 *     <li>The test message should now be sent.</li>
 *   </ol>
 * - 47 (`BOOK_ADD_STAFF`): Class Booking Notification - Staff.
 *
 *   Sent to the staff member informing them that a client has booked their class.
 * - 210 (`BOOK_CANCEL`): Sent if a client cancels a booking (used in automations).
 * - 23 (`BOOK_CANCEL_ADMIN_CLASS`): Class Booking (Reservation) Cancelled by Staff.
 *
 *   Sent after a staff member cancels a client reservation for a class.
 * - 57 (`BOOK_CANCEL_ADMIN_ENROLLMENT`): Enrollment Booking Cancelled by Staff.
 *
 *   Sent after a staff member cancels a client reservation for a class.
 * - 128 (`BOOK_CANCEL_ENROLLMENT_SESSION`): Enrollment Session Cancellation Notification
 *
 *   Sent to a client when an event session(s) are canceled.
 * - 3 (`BOOK_CANCEL_FREE_CLASS`): Class Cancelled by Client - Early.
 *
 *   Sent after a class reservation is cancelled by a client early. Cancellations are considered to be early if they
 * are
 *   made before the late cancel window that you’ve set in your Business Policy settings.
 *
 *   <h2>Acceptance test</h2>
 *   <ol>
 *     <li>Select a user (not a staff, not an administrator). The e-mail you seek to send will be sent to that user.
 *       And you will need to log in under that user.</li>
 *     <li>Add a book to the user you selected. See `RsMailSid::BOOK_ADD` for details.</li>
 *     <li>Login as that user. Go to Profile - My Schedule. Find the class there, click "Cancel" button.</li>
 *     <li>Process tasks.</li>
 *     <li>Process cron.</li>
 *     <li>The message should now be sent to the user you selected.</li>
 *   </ol>
 * - 58 (`BOOK_CANCEL_FREE_ENROLLMENT`): Enrollment Cancelled by Client - Early.
 * - 4 (`BOOK_CANCEL_PENALTY_CLASS`): Class Cancelled By Client - Late.
 *
 *   Sent after a class reservation is cancelled by a client late. Cancellations are considered to be late if they are
 *   made after the late cancel window that you’ve set in your Business Policy settings.
 * - 59 (`BOOK_CANCEL_PENALTY_ENROLLMENT`): Enrollment Cancelled By Client - Late.
 * - 48 (`BOOK_CANCEL_STAFF`): Class Booking Cancellation Notification - Staff.
 *
 *   Sent to the staff member informing them that a client has cancelled their class reservation.
 * - 69 (`BOOK_ENROLLMENT`): Enrollment Booking Confirmation.
 * - 92 (`BOOK_ENROLLMENT_CANCEL_STAFF`): Enrollment Booking Cancellation Notification - Staff
 *
 *   Sent to a staff member informing them that a client has cancelled their enrollment.
 * - 91 (`BOOK_ENROLLMENT_STAFF`): Enrollment Booking Notification - Staff.
 *
 *   Sent to a staff member informing them that a client has booked their enrollment.
 * - 73 (`BOOK_FIRST`): Thanks for your interest.
 *
 *   Sent to prospective clients after they sign up online.
 * - 169 (`BOOK_PROMOTE_CONFIRM_APPOINTMENT`): Appointment Wait List Promotion (Client Confirmation Required)
 *
 *   Sent to a client to confirm they promote from wait list to active list.
 * - 53 (`BOOK_PROMOTE_CONFIRM_CLASS`): Waitlist Promotion (Client Confirmation Required)
 *
 *   Sent after the client is promoted from the waiting list for a class.
 * - 60 (`BOOK_PROMOTE_CONFIRM_ENROLLMENT`): Waitlist Promotion (Client Confirmation Required)
 *
 *   Sent after the client is promoted from the waiting list for an enrollment.
 * - 168 (`BOOK_PROMOTE_DIRECT_APPOINTMENT`): Appointment Wait List Promotion (Confirmation not Required).
 *
 *   Sent after the client is promoted from the waiting list for an appointment.
 * - 8 (`BOOK_PROMOTE_DIRECT_CLASS`): Waitlist Promotion (Client Confirmation Not Required)
 *
 *   Sent after the client is promoted from the waiting list for a class.
 * - 61 (`BOOK_PROMOTE_DIRECT_ENROLLMENT`): Waitlist Promotion (Client Confirmation Not Required)
 *
 *   Sent after the client is promoted from the waiting list for an enrollment.
 * - 25 (`BOOK_REMIND_CLASS`): Class Reminder.
 *
 *   Sent to the client reminding about an upcoming class reservation.
 * - 62 (`BOOK_REMIND_ENROLLMENT`): Enrollment Reminder.
 *
 *   Sent to the client reminding about an upcoming enrollment.
 * - 234 (`BOOK_REMIND_SERVICE_LIST_USER`): Multiple Appointment Reminder (Client).
 *
 *   Sent to remind the client about all of their appointments on the same day, in one message. It is sent instead
 *   of several appointment reminders, when the client has several appointments on the same day. It is off by
 *   default. The time of sending comes from the schedule of {@link \WlSdk\RsMailSid}.
 * - 27 (`BOOK_REMIND_SERVICE_STAFF`): Appointment Reminder - Staff.
 *
 *   Sent to the staff member reminding them about an upcoming appointment.
 * - 26 (`BOOK_REMIND_SERVICE_USER`): Appointment Reminder.
 *
 *   Sent to the client reminding about an upcoming reservation.
 * - 101 (`BOOK_REPEAT_ADD`): Class Booking Confirmation.
 *
 *   Sent after a client books the recurring sessions.
 * - 102 (`BOOK_REPEAT_CANCEL`): Class Booking Cancelled.
 *
 *   Sent after a client cancels the recurring sessions.
 * - 166 (`BOOK_REPEAT_WAIT`): Recurrent Class Reservation Wait List.
 *
 *   Sent when a client books a recurring class and is placed on more than one wait list.
 * - 39 (`BOOK_VISIT`): Class Review Request.
 *
 *   Sent after the client visits a new class requesting that he/she write a review about their experience.
 * - 165 (`BOOK_WAIT_APPOINTMENT`): Appointment Reservation Wait List.
 *   Sent when an appointment is full and the client is placed on the waiting list.
 * - 2 (`BOOK_WAIT_CLASS`): Class Reservation Wait List.
 *
 *   Sent when a class is full and the client is placed on the waiting list.
 * - 63 (`BOOK_WAIT_ENROLLMENT`): Enrollment Reservation Wait List.
 *   Sent when an enrollment is full and the client is placed on the waiting list.
 * - 154 (`BUSINESS_ACCOUNT_CHURN`): Sent when a business account or location is churned.
 * - 82 (`BUSINESS_ACCOUNT_PAY_FAIL`): Sent to business owner if payment for account failed.
 * - 83 (`BUSINESS_ACCOUNT_PAY_NOTIFY`): Sent to business owners as notification in one day before payment for account.
 * - 81 (`BUSINESS_ACCOUNT_PAY_OK`): Sent to business owner on successful payment for account.
 * - 155 (`BUSINESS_ACCOUNT_POSTCARD_LIMIT`): Sent when the monthly postcard limit is exceeded.
 * - 158 (`BUSINESS_ACCOUNT_SUBSCRIPTION_DISCOUNT`): Sent when subscription price has been overridden and is less than
 * the configured notification threshold.
 * - 151 (`BUSINESS_ACCOUNT_SUBSCRIPTION_OVERRIDE`): Sent when subscription price has been overridden twice or more.
 * - 156 (`BUSINESS_ACCOUNT_SUBSCRIPTION_PAYMENT`): Sent when a subscription payment is marked as paid.
 * - 134 (`BUSINESS_ACCOUNT_SUBSCRIPTION_SKIP`): Sent when subscription skip payment setting has been changed.
 * - 152 (`BUSINESS_ACCOUNT_SUBSCRIPTION_UNDERPAYING`): Sent when a new subscription has been added, and the business
 * is paying for fewer locations than they have.
 * - 157 (`BUSINESS_ACCOUNT_VIRTUAL_SIGNUP`): Sent when a user signs up for the virtual service.
 * - 175 (`BUSINESS_ACCOUNT_VIRTUAL_UPGRADE`): Sent when a business adds more licenses to their `FitLIVE` subscription.
 * - 192 (`BUSINESS_CREATE`): Sends to client after the first-level onboarding, providing them with login information
 *   and next steps for using their trial account.
 * - 164 (`BUSINESS_MESSAGE_SUBSCRIBE`): Email sales@wellnessliving.com when user changes Message Center plan
 * - 179 (`BUSINESS_PARTNER_BANNER`): Email to the marketing to remind to upload the 'Partner Program 30-Day
 * Notification Banner' to all businesses accounts.
 * - 180 (`BUSINESS_PARTNER_BANNER_CUSTOMER`): Email to the marketing to remind to upload the 'Partner Program 30-Day
 * Notification Banner' to business account.
 * - 119 (`BUSINESS_PARTNER_ENROLL`): Email to the admins that business staff member wants to take a part in the
 * partner program.
 *
 *   Note! This email is not sent anymore because there is no need to enroll in the partner program (enrollment occurs
 *   automatically). For details see:
 * - 143 (`BUSINESS_PARTNER_REFERRAL_MAIL_NEW`): Email to the staff members of the partner business when a new lead
 * comes in through his partnership.
 * - 145 (`BUSINESS_PARTNER_REFERRAL_MAIL_REACH_ADMIN_PARTNER`): Email to the admins when a referral reaches a certain
 * period of paid subscription about sending a check to partner business.
 * - 148 (`BUSINESS_PARTNER_REFERRAL_MAIL_REACH_ADMIN_REFERRAL`): Email to the admins when a referral reaches a certain
 * period of paid subscription about sending a check to referral business.
 * - 146 (`BUSINESS_PARTNER_REFERRAL_MAIL_REACH_PARTNER`): Email to the staff members of the partner business when a
 * referral reaches a certain period of paid subscription.
 * - 147 (`BUSINESS_PARTNER_REFERRAL_MAIL_REACH_REFERRAL`): Email to the staff members of the referred business when
 * they reaches a certain period of paid subscription.
 * - 144 (`BUSINESS_PARTNER_REFERRAL_MAIL_SUBSCRIBE`): Email to the staff members of the partner business when a
 * referral has been subscribed.
 * - 139 (`BUSINESS_PHONE`): Business registered its business phone number.
 * - 141 (`BUSINESS_SMS_CHAT`): Sent when send/receive SMS in Two-Way SMS chat.
 * - 202 (`CANCELLATION_REQUEST_AI`): Sent to staff when the AI Agent captures a cancellation request.
 * - 201 (`CLASS_BOOK_AI`): Sent to staff when CAASI receives a request for booking.
 * - 199 (`CLASS_BOOKED_AI`): Alerts staff that the AI Agent has completed a class booking for a client.
 * - 24 (`CLASS_EDIT_CLASS`): Class Type Modified Has Changed.
 *
 *   Sent after the class title or class category have changed. Sent to all clients who have the class booked.
 * - 64 (`CLASS_EDIT_ENROLLMENT`): Enrollment Type Modified Has Changed.
 *
 *   Sent after the enrollment title have changed. Sent to all clients who have the enrollment booked.
 * - 16 (`CLASS_PERIOD_CANCEL_CLASS`): Class cancelled by staff.
 *
 *   Sent after a staff member cancels a class.
 * - 66 (`CLASS_PERIOD_CANCEL_ENROLLMENT`): Enrollment cancelled by staff.
 *
 *   Sent after a staff member cancels an enrollment.
 * - 17 (`CLASS_PERIOD_CHANGE_CLASS`): Class Schedule Details Changed Modified.
 *
 *   Sent after a staff member modifies a scheduled class.
 * - 65 (`CLASS_PERIOD_CHANGE_ENROLLMENT`): Enrollment Schedule Details Changed Modified.
 *
 *   Sent after a staff member modifies a scheduled of enrollment.
 * - 135 (`CLASSES_CANCEL_STAFF`): Class Cancellation Notification - Staff.
 *
 *   Sent to a staff after class cancelled by staff.
 * - 100 (`CLASSES_PERIOD_CHANGE_CLASSES_STAFF`): Class Schedule Details Changed.
 *   Sent after a staff member modifies a scheduled class.
 * - 109 (`CLASSES_PROMOTE`): Email to the business members with information about newly added class schedule.
 *
 *   Sent after a clients, when new schedule is added.
 *
 *   <h2>Acceptance test</h2>
 *   <ol>
 *     <li>Enter a business backend.</li>
 *     <li>Config email.</li>
 *     <li>Adds schedule to the selected in email settings class.</li>
 *     <li>Check that selected clients got an email.</li>
 *   </ol>
 * - 124 (`CLASSES_STAFF_RECURRENT`): A reminder for the staff about an upcoming recurrent class.
 *   Sent after a new recurrent class booking occurs.
 * - 125 (`CLASSES_STAFF_RECURRENT_CANCEL`): A notification to the staff about a cancellation of a recurrent class.
 * - 110 (`CLASSES_STAFF_SUBSTITUTION`): Staff member that conducts the class is changed (a new staff member is added,
 * or an existing staff member is substituted).
 *   Sent after a staff member modifies a scheduled class.
 * - 117 (`CLASSES_STAFF_SUBSTITUTION_REMIND`): Send to the staff a remind about an upcoming class session.
 *   It is sent only when this staff is a substitution.
 * - 161 (`CLASSES_VIDEO_PUBLISH`): Sent to the client after a video uploaded to an attendance list is published.
 * - 221 (`CLIENT_BIRTHDAY`): Automated marketing email sent on the client's birthday.
 * - 238 (`CLIENT_MADE_REFERRAL`): Sent to a client who referred another client (used in automations: the trigger
 * "Client made a referral").
 * - 237 (`CLIENT_REFERRED`): Sent to a client who was referred by another client (used in automations: the trigger
 * "Client was referred").
 * - 98 (`CONTRACT_COPY`): Send a copy of contract.
 * - 84 (`COUPON_PURCHASE`): Sent after purchase of coupon.
 * - 129 (`EVENT_BOOK_SESSION_CLIENT`): Enrollment Session(s) Booking Confirmation.
 * - 130 (`EVENT_BOOK_SESSION_STAFF`): Enrollment Session(s) Booking Notification - Staff.
 * - 160 (`EVENT_PROMOTE`): Email to the business members with information about newly added event schedule.
 *
 *   Sent after a clients, when new schedule is added.
 * - 162 (`EVENT_VIDEO_PUBLISH`): Sent to the client after a video uploaded to an attendance list is published.
 * - 133 (`FEEDBACK_DIALOG`): Staff sent feedback with some comment.
 *
 *   All functionality related to this feature has been removed from the codebase.
 * - 182 (`FITBUILDER_MAIL_COMMENT`): New Comment on Logged Result.
 * - 183 (`FITBUILDER_MAIL_LIKE`): New Likes on Comment.
 * - 184 (`FITBUILDER_MAIL_THUMB`): Thumbs up on Logged Result.
 * - 185 (`FITBUILDER_MAIL_WORKOUT`): Workout of the day.
 * - 218 (`GUEST_PASS_EXPIRED`): Guest Pass invitation expired.
 * - 217 (`GUEST_PASS_INVITATION`): Guest Pass invitation sent.
 * - 219 (`GUEST_PASS_REMINDER`): Guest Pass invitation reminder.
 * - 150 (`HELP_POPUP_EMAIL`): For staff members to send emails to support using the help popup.
 * - 176 (`INTEGRATION_AUTYMATE_ENROLLMENT`): Sent when a business enrolls in Autymate.
 * - 178 (`INTEGRATION_COLLECTION_ALDOUS`): Sent when a business subscribes to collections.
 * - 138 (`INTEGRATION_ZOOM_CONFIRMATION`): Email, which is sent when a customer has connected a paid Zoom account.
 *
 *   Is sent to administrators or to a special address if set `MAIL_RECIPIENT`.
 * - 97 (`LANDING_CONTACT`): Request a demo from landing page.
 * - 163 (`LEAD_ADDED_STAFF`): Sent to staff member informing them that a new client has entered their information into
 * the Lead Capture Widget.
 * - 87 (`LEAD_CAPTURE`): Sent to the client after they fill out a Lead Capture Form on the website of a business.
 * - 197 (`LEAD_CAPTURE_AI`): Sent to staff when CAASI captures a new lead from a conversation,
 *   including contact details and any provided inquiry notes.
 * - 231 (`LEAD_STAGE_NO_ACTIVITY`): Sent to a client when they have stayed in a lead stage for a set time without any
 * activity of their own
 *   (used in automations).
 * - 224 (`LEAD_STAGE_UPDATED`): Sent to staff when a lead's stage is updated in the Lead Capture Form.
 * - 96 (`LOGIN_ANNIVERSARY`): Sent to client on annual anniversary of the Member Since date.
 * - 42 (`LOGIN_ATTENDANCE`): Attendance List.
 *
 *   Sent to the staff member with their attendance list for the day.
 * - 79 (`LOGIN_BACK`): Sent when user long time did not visit location, and it not has active promotion.
 *   Client Win-Back send only for inactive members {@link \WlSdk\Wl\Login\Type\SystemSid}.
 * - 49 (`LOGIN_BIRTHDAY`): Email to send on the day, when client has birthday.
 * - 51 (`LOGIN_CARD_EXPIRE`): Clients Payment Card expires this month.
 * - 123 (`LOGIN_MAIL_CONFIRM`): Email address confirmation.
 *   Sends after client registration to confirm the email address.
 * - 22 (`LOGIN_MESSAGE`): Custom Client Email #1.
 *
 *   Should not have high priority as this is often a big sending from the reports to all clients of the business.
 * - 72 (`LOGIN_PENALTY_APPOINTMENT`): Client no show.
 *
 *   Sent if the client does not show up to an appointment that they have reserved.
 * - 15 (`LOGIN_PENALTY_CLASS`): Client no show.
 *
 *   Sent if the client does not show up to a class that they have reserved.
 * - 67 (`LOGIN_PENALTY_ENROLLMENT`): Client no show.
 *
 *   Sent if the client does not show up to an enrollment that they have reserved.
 * - 159 (`LOGIN_PURCHASE_ACCOUNT`): Billed to Account. Sent to the client when any purchase was billed to their
 * account balance.
 * - 235 (`LOGIN_RANK_READY_STAFF`): Sent to a staff member when a client has met the criteria for promotion to the
 * next belt.
 * - 50 (`LOGIN_RETENTION`): Sent to a client when they haven't visited in a set number of days,
 *   but still have an active pass or membership.
 *   Client Retention send only for active members {@link \WlSdk\Wl\Login\Type\SystemSid} and custom client types.
 * - 213 (`LOGIN_STATEMENT_NEW`): Sent to the client when a new account statement becomes available.
 *   Email includes the statement as a PDF attachment.
 * - 9 (`LOGIN_WELCOME`): Sent to all new users after they create an account for the first time.
 * - 223 (`MARKETING_AUTOMATION_NOTIFY_STAFF`): Sent to selected staff or staff roles when a marketing automation flow
 * reaches a Notify Staff step.
 * - 214 (`MEMBER_GROUP_USER_ADD`): Client added to a member group.
 * - 215 (`MEMBER_GROUP_USER_REMOVE`): Client removed from a member group.
 * - 203 (`MEMBERSHIP_QUERY`): Sent to staff when the AI Agent logs a membership or purchase query.
 * - 191 (`NOTIFICATION_OTP`): Sent OTP code by sms or email to validate phone number or email address.
 * - 187 (`PASSPORT_LOGIN_ENTER`): Sent OTP code by sms and email for the user sign in.
 * - 205 (`PASSPORT_LOGIN_MERGE`): Notification about email address is changed due to merge.
 * - 226 (`PASSPORT_PASSKEY_ADD`): Notification to a staff member that a passkey was added to their account.
 * - 227 (`PASSPORT_PASSKEY_REMOVE`): Notification to a staff member that a passkey was removed from their account.
 * - 85 (`PAY_ACCOUNT_INVOICE`): E-mail with a list of user's payment account transactions for last `62` days.
 *
 *   <h2>Acceptance test</h2>
 *
 *   <ul><li>Initial conditions: you'll need a user with an e-mail that you can receive e-mail to.</li>
 *
 *   <li>Go to business backend - store. Purchase anything. Pay with user's account.</li>
 *
 *   <li>Go to Reports - Client - Account Balance. Click 'Send invoice' in the row of that user.</li>
 *
 *   <li>Execute cron. Check e-mail box. There should be an invoice e-mail.
 *
 *   Check that there is information about purchase you've just made.</li>
 * - 116 (`PAY_AUTOMATIC_SUCCESS`): Automatic payment success.
 *
 *   Sent to the customer in the following cases:
 *   * An automatic renewal of a purchase option is successful.
 *   * Recurrent payment of installment plan is successful.
 *   * Suspended payment completed successfully {@link \WlSdk\Wl\Catalog\Payment\Task}.
 *   * When status of a recurrently paid transaction is changed to {@link \WlSdk\RsPayTransactionStatusSid}.
 *
 *   Should be disabled by default according to the task (see link below).
 * - 236 (`PAY_BANK_FAIL_STUDIO`): A bank payment of a client to the studio failed.
 *
 *   Sent to the staff of the studio when a waiting bank payment of Stripe (the Canadian pre-authorized debit or the
 *   US bank debit) fails after the purchase, so that the studio knows that the client owes the amount again.
 *
 *   The class of the email is `Thoth\WlPay\Bank\Fail\Studio\Mail` of SAL, see {@link \WlSdk\RsMailSid}. It is a
 *   text here and not a `@see` link: SAL is released after the monolith, and a link to a class that does not exist yet
 *   fails the documentation check of this class.
 * - 228 (`PAY_DISPUTE_FUNDS_FAIL`): Funds of a Stripe dispute must be moved by hand.
 *
 *   Sent to Finance when the recovery of the amount from the studio (the transfer reversal) or the repayment to the
 *   studio after a won dispute failed.
 * - 229 (`PAY_DISPUTE_STUDIO`): A client disputed a payment to the studio.
 *
 *   Sent to the owners of the studio when a client's bank takes back a payment (a chargeback).
 * - 230 (`PAY_DISPUTE_SUPPORT`): A chargeback that Smart Disputes does not take must be contested by Support.
 *
 *   Sent to the group mailbox of Support when a client's bank takes back a payment and Stripe does not submit the
 *   evidence itself, with the response deadline. The mail to the studio says that Support contests such a dispute.
 * - 181 (`PAY_TRANSACTION_FAIL`): Transaction failed.
 *
 *   Sent to support whenever transaction fails.
 * - 222 (`PHONE_AGENT_CALL_RECEIVED`): Sent to staff when CAASI's Phone Agent concludes a call, regardless of outcome
 *   (resolved by CAASI, transferred live, or callback requested).
 * - 137 (`PRESENCE_ACTIVATE`): Request a custom website subscription.
 * - 127 (`PRODUCT_PURCHASE`): Sent after purchase of product.
 * - 93 (`PROFILE_MAIL_CHANGE`): Email to inform user that they email is changed.
 * - 86 (`PROFILE_MAIL_CONFIRM`): Email to confirm new email address after it was changed.
 * - 111 (`PROFILE_PASSWORD_CHANGE`): Mail to inform the user that their password has been changed.
 * - 142 (`PROFILE_PASSWORD_RESET`): Mail containing reset password link to allow the user to change their password.
 * - 43 (`PROMOTION_LOW`): Few Pass Visits Remaining.
 *
 *   Sent when the client only has a few visits remaining on their pass.
 * - 153 (`PROMOTION_MEMBERSHIP_CANCEL`): Sent when membership is canceled.
 * - 193 (`PROMOTION_MEMBERSHIP_CANCEL_STAFF`): Sent to staff when membership is canceled.
 * - 77 (`PROMOTION_MEMBERSHIP_EXPIRE`): Sent when membership expires.
 * - 106 (`PROMOTION_MEMBERSHIP_PAY_ACCOUNT`): Membership Payment - Billed to Account.
 *
 *   Sent to the customer to inform them that their account after purchase became negative.
 *   Sent in the following cases:
 *   * Automatic renewal of a purchase option.
 *   * Account payment for installment plan.
 *   * Suspended payment {@link \WlSdk\Wl\Catalog\Payment\Task}.
 * - 55 (`PROMOTION_MEMBERSHIP_PAY_FAIL`): Automatic Payment Failed.
 *
 *   In case of unsuccessful Credit Card transaction.
 *
 *   Sent to the customer in the following cases:
 *   * An automatic renewal of a purchase option is failed.
 *   * Recurrent payment of installment plan is failed.
 *   * Suspended payment failed {@link \WlSdk\Wl\Catalog\Payment\Task}.
 * - 56 (`PROMOTION_MEMBERSHIP_PAY_OK`): Membership Payment Confirmation.
 *
 *   In case of a successful Credit Card transaction.
 *
 *   Sent to the customer when a payment has been made toward their membership.
 *   Sent to the customer in the following cases:
 *   * An automatic renewal of a purchase option is failed.
 *   * Recurrent payment of installment plan is failed.
 * - 75 (`PROMOTION_MEMBERSHIP_REACTIVATE`): Sent to the customer after their membership is renewed.
 * - 78 (`PROMOTION_MEMBERSHIP_RENEW`): Sent before certain count of days before membership renews.
 * - 76 (`PROMOTION_PURCHASE`): Sent after purchase of promotion.
 * - 136 (`PROMOTION_RECEIPT`): Receipt sent after purchase of promotion.
 * - 212 (`PROMOTION_USED`): Sent after a client attended a visit using a purchase option (used in automations).
 * - 194 (`PURCHASE_HOLD`): Sent to the customer when a promotion is paused.
 * - 186 (`PURCHASE_HOLD_EXPIRING`): Sends to the clients when purchase option hold expiring soon.
 * - 52 (`PURCHASE_PAYMENT`): Purchase Receipt.
 *
 *   Sent to the customer when he makes a purchase in online store.
 *
 *   Is not sent, when staff made a purchase for the client.
 *
 *   <h2>Acceptance test #1</h2>
 *   <ol>
 *     <li>Go to store. Buy something.</li>
 *     <li>At confirmation order page, click "Email Receipt" button.</li>
 *   </ol>
 *   <h2>Acceptance test #2</h2>
 *   <ol>
 *     <li>Go to user profile - Purchases.</li>
 *     <li>Near a purchase, select Actions - Email receipt.</li>
 *   </ol>
 * - 107 (`PURCHASE_PAYMENT_ACCOUNT`): Purchase Receipt.
 *   Sent to the customer when staff made a purchase for the client.
 *
 *   Is not sent, when client purchased anything in online store.
 * - 115 (`PURCHASE_PAYMENT_POS`): Purchase Receipt.
 *
 *   Sent to the customer when he makes a purchase.
 *
 *   <h2>Acceptance test #1</h2>
 *   <ol>
 *     <li>Go to store. Buy something.</li>
 *     <li>At confirmation order page, click "Email Receipt" button.</li>
 *   </ol>
 *   <h2>Acceptance test #2</h2>
 *   <ol>
 *     <li>Go to user profile - Purchases.</li>
 *     <li>Near a purchase, select Actions - Email receipt.</li>
 *   </ol>
 * - 95 (`PURCHASE_PRODUCT_INVENTORY`): Sent to Business Owner when the re-order level has been reached for some
 * product.
 * - 74 (`PURCHASE_PROMOTION_INTRODUCTORY`): Thanks for purchasing an introductory offer.
 *
 *   Sent to the client after they purchase an introductory offer.
 *
 *   Whether delay sending email after purchasing is set to 0 the introductory email will be delayed 5 - 10 minutes
 *   to allow for client group recalculation to occur .
 * - 108 (`PURCHASE_REFUND`): Send refund receipt.
 * - 172 (`QUIZ_FORM_SUBMITTION`): Quiz form submission - Client.
 *
 *   Send to a client informing them that a form has been submitted.
 * - 174 (`QUIZ_INDEX`): Email to wellnessliving team when user changes Quiz Subscription plan.
 * - 171 (`QUIZ_NOTIFICATION`): Quiz submitted - Staff.
 *
 *   Send to a staff member informing them that a form has been submitted.
 * - 173 (`QUIZ_NOTIFICATION_REMIND`): Quiz submitted - Staff.
 *
 *   Send to a staff member informing them of a reminder.
 * - 232 (`QUIZ_RESPONSE_SUBMIT`): Sent to a client after they submitted a form (used in automations: the trigger "Form
 * submitted").
 * - 177 (`REPORT_EXPORT`): Email to wellnessliving team when businesses perform actions which is exporting data
 *   that indicate that they are making steps to cancel their WL account.
 * - 38 (`REVIEW_ADD`): New Customer Review - Staff.
 *
 *   Sent to the business to inform them that they have a new customer review.
 * - 45 (`REVIEW_REPLY`): Owner Replied to Review.
 *
 *   Sent to the reviewer when the business owner replied to their customer review.
 * - 216 (`REVIEW_USER_LEFT`): Client left a review.
 * - 120 (`REWARD_PRIZE_CLIENT`): Event redeems a reward (points or prizes) for client.
 * - 121 (`REWARD_PRIZE_STAFF`): Event redeems a reward (points or prizes) for staff.
 * - 126 (`SALE_STAFF`): Sale Has Been Made.
 *
 *   Sent after staff/client makes a purchase at the point of sale or in the online store.
 * - 208 (`SERVICE_BOOK`): Sent after booking a service (used in automations).
 * - 122 (`SKIN_APPLICATION_CONNECT`): Event when finished push certification for ios devices.
 * - 196 (`STAFF_CALLBACK_REQUEST`): Notifies staff when CAASI captures a client request for a staff connect,
 *   including their contact details and any relevant notes from the conversation.
 * - 104 (`TASK_ASSIGN`): Sends when task assigned to staff.
 * - 233 (`TASK_REMIND`): Sends to a staff member to remind them that a task is due soon.
 * - 99 (`TERM_COPY`): Send a copy of waiver.
 * - 225 (`TICKET_PURCHASE`): Sent after a ticketed event is purchased.
 *
 *   Contains the order summary and QR codes of the tickets. Is sent to a buyer with or without an account.
 * - 112 (`USER_CAMPAIGN`): Global email campaigns allows to send email to all clients, business owners, admins, etc.
 * - 140 (`VIDEO_SUBSCRIPTION_UPGRADE`): Request a video subscription.
 *
 *   Triggers by staff member via `put()`.
 *
 *   Is sent to administrators or to a special address if set `MAIL_RECIPIENT`.
 * - 94 (`VISIT_CAMPAIGN`): Sent after visit the service.
 * - 209 (`VISIT_NOSHOW`): Sent if a client does not show up to a service reserved by (used in automations).
 * - 190 (`VISIT_RECEIPT_RECEIPT`): Visit receipt.
 * - 149 (`ZOOM_LICENSE_LACK`): Email, which is sent when a Zoom license is lack.
 */
class RsMailSid
{
    /** Sent when a client abandons a checkout (used in automations). */
    public const ABANDONED_CHECKOUT = 220;

    /** Sent by CASSI phone agent, when client requests a booking url. */
    public const AI_LINK_BOOK = 206;

    /** Sent by CASSI phone agent, when client requests a purchase url. */
    public const AI_LINK_PURCHASE = 207;

    /** Appointment approved by staff. */
    public const APPOINTMENT_APPROVE_STAFF = 71;

    /** Sent when the AI Agent successfully books an appointment. */
    public const APPOINTMENT_BOOKED_AI = 198;

    /** Appointment Cancelled by Client - Early. */
    public const APPOINTMENT_CANCEL_EARLY_USER = 33;

    /** Appointment Cancelled by Client - Late. */
    public const APPOINTMENT_CANCEL_LATE_USER = 35;

    /** Appointment Cancelled Notification - Staff. */
    public const APPOINTMENT_CANCEL_STAFF = 32;

    /** Sends to the client when appointment has been cancelled by staff. */
    public const APPOINTMENT_CANCEL_STAFF_USER = 80;

    /** Sends to the clients when appointment information has been changed. */
    public const APPOINTMENT_CHANGE_GENERAL_CLIENT = 114;

    /** Sends to the staff members when appointment information has been changed. */
    public const APPOINTMENT_CHANGE_GENERAL_STAFF = 113;

    /** Appointment Change Notification - Staff. */
    public const APPOINTMENT_CHANGE_STAFF = 36;

    /** Appointment Change Notification - Client. */
    public const APPOINTMENT_CHANGE_USER = 37;

    /** New Appointment Notification - Staff. */
    public const APPOINTMENT_CREATE_STAFF = 31;

    /** Appointment Confirmation. */
    public const APPOINTMENT_CREATE_USER = 30;

    /** Multiple Appointment Confirmation (Client). */
    public const APPOINTMENT_CREATE_USER_MULTIPLE = 211;

    /** Notification to a customer about an appointment that has been canceled because not paid. */
    public const APPOINTMENT_PAY_CANCEL = 189;

    /** Notification to a customer about mandatory payment for an appointment. */
    public const APPOINTMENT_PAY_PAY = 188;

    /** Sends one email to a client when several sessions of one or several appointments or single session of recurring */
    public const APPOINTMENT_REPEAT_CANCEL_CLIENT = 103;

    /** Sends one email to staff when several sessions of one or several appointments or single session of recurring */
    public const APPOINTMENT_REPEAT_CANCEL_STAFF = 105;

    /** Sends one email to a client when several sessions of one or several appointments or single session of recurring */
    public const APPOINTMENT_REPEAT_CANCEL_USER = 131;

    /** Sends one email to a staff member with the recurring appointment series of clients whose last session comes within the */
    public const APPOINTMENT_REPEAT_ENDING_STAFF = 240;

    /** Sends one email to a staff member with the dates of recurring appointments that could not be booked and the series that */
    public const APPOINTMENT_REPEAT_SKIP_STAFF = 239;

    /** Sent to staff when the AI Agent receives an appointment request. */
    public const APPOINTMENT_REQUEST_AI = 200;

    /** Requested appointment has been denied. */
    public const APPOINTMENT_REQUEST_DENY = 88;

    /** Appointment has been requested. */
    public const APPOINTMENT_REQUEST_STAFF = 89;

    /** Appointment has been requested. */
    public const APPOINTMENT_REQUEST_USER = 90;

    /** Appointment Wait List Cancellation */
    public const APPOINTMENT_WAIT_REMOVE = 195;

    /** Sent to staff when the AI Agent logs a billing or payment query. */
    public const BILLING_RELATED_QUERY = 204;

    /** Class Booking Confirmation. */
    public const BOOK_ADD_CLASS = 1;

    /** Class Booking Notification - Staff. */
    public const BOOK_ADD_STAFF = 47;

    /** Sent if a client cancels a booking (used in automations). */
    public const BOOK_CANCEL = 210;

    /** Class Booking (Reservation) Cancelled by Staff. */
    public const BOOK_CANCEL_ADMIN_CLASS = 23;

    /** Enrollment Booking Cancelled by Staff. */
    public const BOOK_CANCEL_ADMIN_ENROLLMENT = 57;

    /** Enrollment Session Cancellation Notification */
    public const BOOK_CANCEL_ENROLLMENT_SESSION = 128;

    /** Class Cancelled by Client - Early. */
    public const BOOK_CANCEL_FREE_CLASS = 3;

    /** Enrollment Cancelled by Client - Early. */
    public const BOOK_CANCEL_FREE_ENROLLMENT = 58;

    /** Class Cancelled By Client - Late. */
    public const BOOK_CANCEL_PENALTY_CLASS = 4;

    /** Enrollment Cancelled By Client - Late. */
    public const BOOK_CANCEL_PENALTY_ENROLLMENT = 59;

    /** Class Booking Cancellation Notification - Staff. */
    public const BOOK_CANCEL_STAFF = 48;

    /** Enrollment Booking Confirmation. */
    public const BOOK_ENROLLMENT = 69;

    /** Enrollment Booking Cancellation Notification - Staff */
    public const BOOK_ENROLLMENT_CANCEL_STAFF = 92;

    /** Enrollment Booking Notification - Staff. */
    public const BOOK_ENROLLMENT_STAFF = 91;

    /** Thanks for your interest. */
    public const BOOK_FIRST = 73;

    /** Appointment Wait List Promotion (Client Confirmation Required) */
    public const BOOK_PROMOTE_CONFIRM_APPOINTMENT = 169;

    /** Waitlist Promotion (Client Confirmation Required) */
    public const BOOK_PROMOTE_CONFIRM_CLASS = 53;

    /** Waitlist Promotion (Client Confirmation Required) */
    public const BOOK_PROMOTE_CONFIRM_ENROLLMENT = 60;

    /** Appointment Wait List Promotion (Confirmation not Required). */
    public const BOOK_PROMOTE_DIRECT_APPOINTMENT = 168;

    /** Waitlist Promotion (Client Confirmation Not Required) */
    public const BOOK_PROMOTE_DIRECT_CLASS = 8;

    /** Waitlist Promotion (Client Confirmation Not Required) */
    public const BOOK_PROMOTE_DIRECT_ENROLLMENT = 61;

    /** Class Reminder. */
    public const BOOK_REMIND_CLASS = 25;

    /** Enrollment Reminder. */
    public const BOOK_REMIND_ENROLLMENT = 62;

    /** Multiple Appointment Reminder (Client). */
    public const BOOK_REMIND_SERVICE_LIST_USER = 234;

    /** Appointment Reminder - Staff. */
    public const BOOK_REMIND_SERVICE_STAFF = 27;

    /** Appointment Reminder. */
    public const BOOK_REMIND_SERVICE_USER = 26;

    /** Class Booking Confirmation. */
    public const BOOK_REPEAT_ADD = 101;

    /** Class Booking Cancelled. */
    public const BOOK_REPEAT_CANCEL = 102;

    /** Recurrent Class Reservation Wait List. */
    public const BOOK_REPEAT_WAIT = 166;

    /** Class Review Request. */
    public const BOOK_VISIT = 39;

    /** Appointment Reservation Wait List. */
    public const BOOK_WAIT_APPOINTMENT = 165;

    /** Class Reservation Wait List. */
    public const BOOK_WAIT_CLASS = 2;

    /** Enrollment Reservation Wait List. */
    public const BOOK_WAIT_ENROLLMENT = 63;

    /** Sent when a business account or location is churned. */
    public const BUSINESS_ACCOUNT_CHURN = 154;

    /** Sent to business owner if payment for account failed. */
    public const BUSINESS_ACCOUNT_PAY_FAIL = 82;

    /** Sent to business owners as notification in one day before payment for account. */
    public const BUSINESS_ACCOUNT_PAY_NOTIFY = 83;

    /** Sent to business owner on successful payment for account. */
    public const BUSINESS_ACCOUNT_PAY_OK = 81;

    /** Sent when the monthly postcard limit is exceeded. */
    public const BUSINESS_ACCOUNT_POSTCARD_LIMIT = 155;

    /** Sent when subscription price has been overridden and is less than the configured notification threshold. */
    public const BUSINESS_ACCOUNT_SUBSCRIPTION_DISCOUNT = 158;

    /** Sent when subscription price has been overridden twice or more. */
    public const BUSINESS_ACCOUNT_SUBSCRIPTION_OVERRIDE = 151;

    /** Sent when a subscription payment is marked as paid. */
    public const BUSINESS_ACCOUNT_SUBSCRIPTION_PAYMENT = 156;

    /** Sent when subscription skip payment setting has been changed. */
    public const BUSINESS_ACCOUNT_SUBSCRIPTION_SKIP = 134;

    /** Sent when a new subscription has been added, and the business is paying for fewer locations than they have. */
    public const BUSINESS_ACCOUNT_SUBSCRIPTION_UNDERPAYING = 152;

    /** Sent when a user signs up for the virtual service. */
    public const BUSINESS_ACCOUNT_VIRTUAL_SIGNUP = 157;

    /** Sent when a business adds more licenses to their `FitLIVE` subscription. */
    public const BUSINESS_ACCOUNT_VIRTUAL_UPGRADE = 175;

    /** Sends to client after the first-level onboarding, providing them with login information */
    public const BUSINESS_CREATE = 192;

    /** Email sales@wellnessliving.com when user changes Message Center plan */
    public const BUSINESS_MESSAGE_SUBSCRIBE = 164;

    /** Email to the marketing to remind to upload the 'Partner Program 30-Day Notification Banner' to all businesses accounts. */
    public const BUSINESS_PARTNER_BANNER = 179;

    /** Email to the marketing to remind to upload the 'Partner Program 30-Day Notification Banner' to business account. */
    public const BUSINESS_PARTNER_BANNER_CUSTOMER = 180;

    /** Email to the admins that business staff member wants to take a part in the partner program. */
    public const BUSINESS_PARTNER_ENROLL = 119;

    /** Email to the staff members of the partner business when a new lead comes in through his partnership. */
    public const BUSINESS_PARTNER_REFERRAL_MAIL_NEW = 143;

    /** Email to the admins when a referral reaches a certain period of paid subscription about sending a check to partner business. */
    public const BUSINESS_PARTNER_REFERRAL_MAIL_REACH_ADMIN_PARTNER = 145;

    /** Email to the admins when a referral reaches a certain period of paid subscription about sending a check to referral business. */
    public const BUSINESS_PARTNER_REFERRAL_MAIL_REACH_ADMIN_REFERRAL = 148;

    /** Email to the staff members of the partner business when a referral reaches a certain period of paid subscription. */
    public const BUSINESS_PARTNER_REFERRAL_MAIL_REACH_PARTNER = 146;

    /** Email to the staff members of the referred business when they reaches a certain period of paid subscription. */
    public const BUSINESS_PARTNER_REFERRAL_MAIL_REACH_REFERRAL = 147;

    /** Email to the staff members of the partner business when a referral has been subscribed. */
    public const BUSINESS_PARTNER_REFERRAL_MAIL_SUBSCRIBE = 144;

    /** Business registered its business phone number. */
    public const BUSINESS_PHONE = 139;

    /** Sent when send/receive SMS in Two-Way SMS chat. */
    public const BUSINESS_SMS_CHAT = 141;

    /** Sent to staff when the AI Agent captures a cancellation request. */
    public const CANCELLATION_REQUEST_AI = 202;

    /** Sent to staff when CAASI receives a request for booking. */
    public const CLASS_BOOK_AI = 201;

    /** Alerts staff that the AI Agent has completed a class booking for a client. */
    public const CLASS_BOOKED_AI = 199;

    /** Class Type Modified Has Changed. */
    public const CLASS_EDIT_CLASS = 24;

    /** Enrollment Type Modified Has Changed. */
    public const CLASS_EDIT_ENROLLMENT = 64;

    /** Class cancelled by staff. */
    public const CLASS_PERIOD_CANCEL_CLASS = 16;

    /** Enrollment cancelled by staff. */
    public const CLASS_PERIOD_CANCEL_ENROLLMENT = 66;

    /** Class Schedule Details Changed Modified. */
    public const CLASS_PERIOD_CHANGE_CLASS = 17;

    /** Enrollment Schedule Details Changed Modified. */
    public const CLASS_PERIOD_CHANGE_ENROLLMENT = 65;

    /** Class Cancellation Notification - Staff. */
    public const CLASSES_CANCEL_STAFF = 135;

    /** Class Schedule Details Changed. */
    public const CLASSES_PERIOD_CHANGE_CLASSES_STAFF = 100;

    /** Email to the business members with information about newly added class schedule. */
    public const CLASSES_PROMOTE = 109;

    /** A reminder for the staff about an upcoming recurrent class. */
    public const CLASSES_STAFF_RECURRENT = 124;

    /** A notification to the staff about a cancellation of a recurrent class. */
    public const CLASSES_STAFF_RECURRENT_CANCEL = 125;

    /** Staff member that conducts the class is changed (a new staff member is added, or an existing staff member is substituted). */
    public const CLASSES_STAFF_SUBSTITUTION = 110;

    /** Send to the staff a remind about an upcoming class session. */
    public const CLASSES_STAFF_SUBSTITUTION_REMIND = 117;

    /** Sent to the client after a video uploaded to an attendance list is published. */
    public const CLASSES_VIDEO_PUBLISH = 161;

    /** Automated marketing email sent on the client's birthday. */
    public const CLIENT_BIRTHDAY = 221;

    /** Sent to a client who referred another client (used in automations: the trigger "Client made a referral"). */
    public const CLIENT_MADE_REFERRAL = 238;

    /** Sent to a client who was referred by another client (used in automations: the trigger "Client was referred"). */
    public const CLIENT_REFERRED = 237;

    /** Send a copy of contract. */
    public const CONTRACT_COPY = 98;

    /** Sent after purchase of coupon. */
    public const COUPON_PURCHASE = 84;

    /** Enrollment Session(s) Booking Confirmation. */
    public const EVENT_BOOK_SESSION_CLIENT = 129;

    /** Enrollment Session(s) Booking Notification - Staff. */
    public const EVENT_BOOK_SESSION_STAFF = 130;

    /** Email to the business members with information about newly added event schedule. */
    public const EVENT_PROMOTE = 160;

    /** Sent to the client after a video uploaded to an attendance list is published. */
    public const EVENT_VIDEO_PUBLISH = 162;

    /** Staff sent feedback with some comment. */
    public const FEEDBACK_DIALOG = 133;

    /** New Comment on Logged Result. */
    public const FITBUILDER_MAIL_COMMENT = 182;

    /** New Likes on Comment. */
    public const FITBUILDER_MAIL_LIKE = 183;

    /** Thumbs up on Logged Result. */
    public const FITBUILDER_MAIL_THUMB = 184;

    /** Workout of the day. */
    public const FITBUILDER_MAIL_WORKOUT = 185;

    /** Guest Pass invitation expired. */
    public const GUEST_PASS_EXPIRED = 218;

    /** Guest Pass invitation sent. */
    public const GUEST_PASS_INVITATION = 217;

    /** Guest Pass invitation reminder. */
    public const GUEST_PASS_REMINDER = 219;

    /** For staff members to send emails to support using the help popup. */
    public const HELP_POPUP_EMAIL = 150;

    /** Sent when a business enrolls in Autymate. */
    public const INTEGRATION_AUTYMATE_ENROLLMENT = 176;

    /** Sent when a business subscribes to collections. */
    public const INTEGRATION_COLLECTION_ALDOUS = 178;

    /** Email, which is sent when a customer has connected a paid Zoom account. */
    public const INTEGRATION_ZOOM_CONFIRMATION = 138;

    /** Request a demo from landing page. */
    public const LANDING_CONTACT = 97;

    /** Sent to staff member informing them that a new client has entered their information into the Lead Capture Widget. */
    public const LEAD_ADDED_STAFF = 163;

    /** Sent to the client after they fill out a Lead Capture Form on the website of a business. */
    public const LEAD_CAPTURE = 87;

    /** Sent to staff when CAASI captures a new lead from a conversation, */
    public const LEAD_CAPTURE_AI = 197;

    /** Sent to a client when they have stayed in a lead stage for a set time without any activity of their own */
    public const LEAD_STAGE_NO_ACTIVITY = 231;

    /** Sent to staff when a lead's stage is updated in the Lead Capture Form. */
    public const LEAD_STAGE_UPDATED = 224;

    /** Sent to client on annual anniversary of the Member Since date. */
    public const LOGIN_ANNIVERSARY = 96;

    /** Attendance List. */
    public const LOGIN_ATTENDANCE = 42;

    /** Sent when user long time did not visit location, and it not has active promotion. */
    public const LOGIN_BACK = 79;

    /** Email to send on the day, when client has birthday. */
    public const LOGIN_BIRTHDAY = 49;

    /** Clients Payment Card expires this month. */
    public const LOGIN_CARD_EXPIRE = 51;

    /** Email address confirmation. */
    public const LOGIN_MAIL_CONFIRM = 123;

    /** Custom Client Email #1. */
    public const LOGIN_MESSAGE = 22;

    /** Client no show. */
    public const LOGIN_PENALTY_APPOINTMENT = 72;

    /** Client no show. */
    public const LOGIN_PENALTY_CLASS = 15;

    /** Client no show. */
    public const LOGIN_PENALTY_ENROLLMENT = 67;

    /** Billed to Account. Sent to the client when any purchase was billed to their account balance. */
    public const LOGIN_PURCHASE_ACCOUNT = 159;

    /** Sent to a staff member when a client has met the criteria for promotion to the next belt. */
    public const LOGIN_RANK_READY_STAFF = 235;

    /** Sent to a client when they haven't visited in a set number of days, */
    public const LOGIN_RETENTION = 50;

    /** Sent to the client when a new account statement becomes available. */
    public const LOGIN_STATEMENT_NEW = 213;

    /** Sent to all new users after they create an account for the first time. */
    public const LOGIN_WELCOME = 9;

    /** Sent to selected staff or staff roles when a marketing automation flow reaches a Notify Staff step. */
    public const MARKETING_AUTOMATION_NOTIFY_STAFF = 223;

    /** Client added to a member group. */
    public const MEMBER_GROUP_USER_ADD = 214;

    /** Client removed from a member group. */
    public const MEMBER_GROUP_USER_REMOVE = 215;

    /** Sent to staff when the AI Agent logs a membership or purchase query. */
    public const MEMBERSHIP_QUERY = 203;

    /** Sent OTP code by sms or email to validate phone number or email address. */
    public const NOTIFICATION_OTP = 191;

    /** Sent OTP code by sms and email for the user sign in. */
    public const PASSPORT_LOGIN_ENTER = 187;

    /** Notification about email address is changed due to merge. */
    public const PASSPORT_LOGIN_MERGE = 205;

    /** Notification to a staff member that a passkey was added to their account. */
    public const PASSPORT_PASSKEY_ADD = 226;

    /** Notification to a staff member that a passkey was removed from their account. */
    public const PASSPORT_PASSKEY_REMOVE = 227;

    /** E-mail with a list of user's payment account transactions for last `62` days. */
    public const PAY_ACCOUNT_INVOICE = 85;

    /** Automatic payment success. */
    public const PAY_AUTOMATIC_SUCCESS = 116;

    /** A bank payment of a client to the studio failed. */
    public const PAY_BANK_FAIL_STUDIO = 236;

    /** Funds of a Stripe dispute must be moved by hand. */
    public const PAY_DISPUTE_FUNDS_FAIL = 228;

    /** A client disputed a payment to the studio. */
    public const PAY_DISPUTE_STUDIO = 229;

    /** A chargeback that Smart Disputes does not take must be contested by Support. */
    public const PAY_DISPUTE_SUPPORT = 230;

    /** Transaction failed. */
    public const PAY_TRANSACTION_FAIL = 181;

    /** Sent to staff when CAASI's Phone Agent concludes a call, regardless of outcome */
    public const PHONE_AGENT_CALL_RECEIVED = 222;

    /** Request a custom website subscription. */
    public const PRESENCE_ACTIVATE = 137;

    /** Sent after purchase of product. */
    public const PRODUCT_PURCHASE = 127;

    /** Email to inform user that they email is changed. */
    public const PROFILE_MAIL_CHANGE = 93;

    /** Email to confirm new email address after it was changed. */
    public const PROFILE_MAIL_CONFIRM = 86;

    /** Mail to inform the user that their password has been changed. */
    public const PROFILE_PASSWORD_CHANGE = 111;

    /** Mail containing reset password link to allow the user to change their password. */
    public const PROFILE_PASSWORD_RESET = 142;

    /** Few Pass Visits Remaining. */
    public const PROMOTION_LOW = 43;

    /** Sent when membership is canceled. */
    public const PROMOTION_MEMBERSHIP_CANCEL = 153;

    /** Sent to staff when membership is canceled. */
    public const PROMOTION_MEMBERSHIP_CANCEL_STAFF = 193;

    /** Sent when membership expires. */
    public const PROMOTION_MEMBERSHIP_EXPIRE = 77;

    /** Membership Payment - Billed to Account. */
    public const PROMOTION_MEMBERSHIP_PAY_ACCOUNT = 106;

    /** Automatic Payment Failed. */
    public const PROMOTION_MEMBERSHIP_PAY_FAIL = 55;

    /** Membership Payment Confirmation. */
    public const PROMOTION_MEMBERSHIP_PAY_OK = 56;

    /** Sent to the customer after their membership is renewed. */
    public const PROMOTION_MEMBERSHIP_REACTIVATE = 75;

    /** Sent before certain count of days before membership renews. */
    public const PROMOTION_MEMBERSHIP_RENEW = 78;

    /** Sent after purchase of promotion. */
    public const PROMOTION_PURCHASE = 76;

    /** Receipt sent after purchase of promotion. */
    public const PROMOTION_RECEIPT = 136;

    /** Sent after a client attended a visit using a purchase option (used in automations). */
    public const PROMOTION_USED = 212;

    /** Sent to the customer when a promotion is paused. */
    public const PURCHASE_HOLD = 194;

    /** Sends to the clients when purchase option hold expiring soon. */
    public const PURCHASE_HOLD_EXPIRING = 186;

    /** Purchase Receipt. */
    public const PURCHASE_PAYMENT = 52;

    /** Purchase Receipt. */
    public const PURCHASE_PAYMENT_ACCOUNT = 107;

    /** Purchase Receipt. */
    public const PURCHASE_PAYMENT_POS = 115;

    /** Sent to Business Owner when the re-order level has been reached for some product. */
    public const PURCHASE_PRODUCT_INVENTORY = 95;

    /** Thanks for purchasing an introductory offer. */
    public const PURCHASE_PROMOTION_INTRODUCTORY = 74;

    /** Send refund receipt. */
    public const PURCHASE_REFUND = 108;

    /** Quiz form submission - Client. */
    public const QUIZ_FORM_SUBMITTION = 172;

    /** Email to wellnessliving team when user changes Quiz Subscription plan. */
    public const QUIZ_INDEX = 174;

    /** Quiz submitted - Staff. */
    public const QUIZ_NOTIFICATION = 171;

    /** Quiz submitted - Staff. */
    public const QUIZ_NOTIFICATION_REMIND = 173;

    /** Sent to a client after they submitted a form (used in automations: the trigger "Form submitted"). */
    public const QUIZ_RESPONSE_SUBMIT = 232;

    /** Email to wellnessliving team when businesses perform actions which is exporting data */
    public const REPORT_EXPORT = 177;

    /** New Customer Review - Staff. */
    public const REVIEW_ADD = 38;

    /** Owner Replied to Review. */
    public const REVIEW_REPLY = 45;

    /** Client left a review. */
    public const REVIEW_USER_LEFT = 216;

    /** Event redeems a reward (points or prizes) for client. */
    public const REWARD_PRIZE_CLIENT = 120;

    /** Event redeems a reward (points or prizes) for staff. */
    public const REWARD_PRIZE_STAFF = 121;

    /** Sale Has Been Made. */
    public const SALE_STAFF = 126;

    /** Sent after booking a service (used in automations). */
    public const SERVICE_BOOK = 208;

    /** Event when finished push certification for ios devices. */
    public const SKIN_APPLICATION_CONNECT = 122;

    /** Notifies staff when CAASI captures a client request for a staff connect, */
    public const STAFF_CALLBACK_REQUEST = 196;

    /** Sends when task assigned to staff. */
    public const TASK_ASSIGN = 104;

    /** Sends to a staff member to remind them that a task is due soon. */
    public const TASK_REMIND = 233;

    /** Send a copy of waiver. */
    public const TERM_COPY = 99;

    /** Sent after a ticketed event is purchased. */
    public const TICKET_PURCHASE = 225;

    /** Global email campaigns allows to send email to all clients, business owners, admins, etc. */
    public const USER_CAMPAIGN = 112;

    /** Request a video subscription. */
    public const VIDEO_SUBSCRIPTION_UPGRADE = 140;

    /** Sent after visit the service. */
    public const VISIT_CAMPAIGN = 94;

    /** Sent if a client does not show up to a service reserved by (used in automations). */
    public const VISIT_NOSHOW = 209;

    /** Visit receipt. */
    public const VISIT_RECEIPT_RECEIPT = 190;

    /** Email, which is sent when a Zoom license is lack. */
    public const ZOOM_LICENSE_LACK = 149;
}
