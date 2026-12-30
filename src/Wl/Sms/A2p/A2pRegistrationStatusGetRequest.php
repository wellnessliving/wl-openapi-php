<?php

namespace WlSdk\Wl\Sms\A2p;

class A2pRegistrationStatusGetRequest
{
    /**
     * Key of the business whose registration status to return.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            ],
            static fn ($v) => $v !== null
        );
    }
}
