<?php

namespace WlSdk\Wl\Mail\Pattern\Edit;

class MailPatternChannelListGetRequest
{
    /**
     * The page of the notifications.
     *
     * `ADMIN_BUSINESS` - the business notifications, `CLIENT_NOTIFICATION` - the client notifications,
     * `STAFF_NOTIFICATION` - the staff notifications.
     *
     * @var int|null
     * @see \WlSdk\RsMailPageSid
     */
    public ?int $id_mail_page = null;

    /**
     * Key of the business.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_mail_page' => $this->id_mail_page,
            'k_business' => $this->k_business,
            ],
            static fn ($v) => $v !== null
        );
    }
}
