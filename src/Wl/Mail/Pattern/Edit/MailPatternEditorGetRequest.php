<?php

namespace WlSdk\Wl\Mail\Pattern\Edit;

class MailPatternEditorGetRequest
{
    /**
     * The notification type. One of {@link \WlSdk\RsMailSid} constants.
     *
     * Only a notification that the clients get is accepted: the notifications of the staff and of the automated
     * marketing are refused.
     *
     * `null` when it is not passed: the request is then refused.
     *
     * @var int|null
     * @see \WlSdk\RsMailSid
     */
    public ?int $id_mail = 22;

    /**
     * Key of the business whose template is read or changed.
     *
     * `null` when it is not passed: the request is then refused.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the template.
     *
     * Required for a notification type that may have several templates in one business: the key of a template of
     * the
     * business, or of a template of the system, whose copy for the business is then read and changed. For any
     * other
     * notification type it is either `null` or the key of the template of the business.
     *
     * @var string|null
     */
    public ?string $k_mail_pattern = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_mail' => $this->id_mail,
            'k_business' => $this->k_business,
            'k_mail_pattern' => $this->k_mail_pattern,
            ],
            static fn ($v) => $v !== null
        );
    }
}
