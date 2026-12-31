<?php

namespace WlSdk\Wl\Achieve\Eligibility\Api;

class EligibilityGetRequest
{
    /**
     * Business the client is viewing, which an offer would be shown on.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The client an offer would be shown to. It must be the signed-in user.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'uid' => $this->uid,
            ],
            static fn ($v) => $v !== null
        );
    }
}
