<?php

namespace WlSdk\Wl\Mail\Domain;

class MailDomainStatusGetResponseDnsRecord
{
    /**
     * Verification status of the record. One of {@link \WlSdk\Wl\Mail\Domain\DomainVerifyStatusSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Mail\Domain\DomainVerifyStatusSid
     */
    public ?int $id_status = null;

    /**
     * Kind of the record. One of {@link \WlSdk\Wl\Mail\Domain\DomainTokenTypeSid} constants: the verification of
     * the domain for the
     * `TXT` record, a DKIM key for a `CNAME` record.
     *
     * @var int|null
     * @see \WlSdk\Wl\Mail\Domain\DomainTokenTypeSid
     */
    public ?int $id_token = null;

    /**
     * Name (host) of the record. For example `_amazonses.example.com` for the `TXT` record and
     * `abc123._domainkey.example.com` for a `CNAME` record.
     *
     * @var string|null
     */
    public ?string $text_host = null;

    /**
     * Type of the DNS record: `TXT` or `CNAME`.
     *
     * @var string|null
     */
    public ?string $text_type = null;

    /**
     * Value of the record. For example `pmBGN/7MjnfhTKUZ06Enqq1PeGUaOkw8lGhcfwefcHU=` for the `TXT` record and
     * `abc123.dkim.amazonses.com` for a `CNAME` record.
     *
     * @var string|null
     */
    public ?string $text_value = null;

    public function __construct(array $data)
    {
        $this->id_status = isset($data['id_status']) ? (int)$data['id_status'] : null;
        $this->id_token = isset($data['id_token']) ? (int)$data['id_token'] : null;
        $this->text_host = isset($data['text_host']) ? (string)$data['text_host'] : null;
        $this->text_type = isset($data['text_type']) ? (string)$data['text_type'] : null;
        $this->text_value = isset($data['text_value']) ? (string)$data['text_value'] : null;
    }
}
