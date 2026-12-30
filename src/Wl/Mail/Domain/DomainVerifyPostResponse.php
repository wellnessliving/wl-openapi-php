<?php

namespace WlSdk\Wl\Mail\Domain;

/**
 * Response from POST
 */
class DomainVerifyPostResponse
{
    /**
     * DNS records that the person adds at the DNS host of the saved domain, so that the domain is verified. The
     * type,
     * the name and the value of each record are entered as they are given here.
     *
     * Empty if nothing was saved: the domain was to be copied from another business of the same franchise, and
     * that
     * business removed it while the request ran.
     *
     * @var DomainVerifyPostResponseDnsRecord[]|null
     */
    public ?array $a_dns_record = null;

    public function __construct(array $data)
    {
        $this->a_dns_record = isset($data['a_dns_record']) ? array_map(static fn ($item) => new DomainVerifyPostResponseDnsRecord((array)$item), (array)$data['a_dns_record']) : null;
    }
}
