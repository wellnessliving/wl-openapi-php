<?php

namespace WlSdk\Wl\Mail\Domain;

/**
 * Response from GET
 */
class MailDomainStatusGetResponse
{
    /**
     * DNS records that the person adds at the DNS host of the email domain of the business, so that the domain is
     * verified, each with its current verification status. The type, the name and the value of each record are
     * entered as they are given here.
     *
     * Empty if the business has no email domain, or if the current user may not edit the email settings of the
     * business ({@link \WlSdk\Wl\Mail\Domain\MailDomainStatusGetResponse::$is_domain_settings_access} is `false`).
     *
     * @var MailDomainStatusGetResponseDnsRecord[]|null
     */
    public ?array $a_dns_record = null;

    /**
     * Indicates if the current user has access to Setup > Business > Email Settings.
     * `true` if the user may follow the domain verification link.
     * `false` if the user should be directed to ask an administrator instead.
     *
     * @var bool|null
     */
    public ?bool $is_domain_settings_access = null;

    /**
     * Indicates if the business email domain is verified.
     * `true` if the domain is configured and its status is {@link \WlSdk\Wl\Mail\Domain\DomainVerifyStatusSid}.
     *
     * @var bool|null
     */
    public ?bool $is_domain_verified = null;

    /**
     * Reply-to email address emails of this business are answered to.
     *
     * The address built from the verified email domain when the business has one, because a verified
     * domain takes over the reply-to address: Setup > Business > Email Settings then shows the domain
     * address instead of the business reply-to field. The business reply-to setting otherwise.
     *
     * Empty if the business has neither on file.
     *
     * @var string|null
     */
    public ?string $text_mail_reply = null;

    public function __construct(array $data)
    {
        $this->a_dns_record = isset($data['a_dns_record']) ? array_map(static fn ($item) => new MailDomainStatusGetResponseDnsRecord((array)$item), (array)$data['a_dns_record']) : null;
        $this->is_domain_settings_access = isset($data['is_domain_settings_access']) ? (bool)$data['is_domain_settings_access'] : null;
        $this->is_domain_verified = isset($data['is_domain_verified']) ? (bool)$data['is_domain_verified'] : null;
        $this->text_mail_reply = isset($data['text_mail_reply']) ? (string)$data['text_mail_reply'] : null;
    }
}
