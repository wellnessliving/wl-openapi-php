<?php

namespace WlSdk\Wl\Calendar\Provider;

class ProviderStateGetRequest
{
    /**
     * Key of the business where the signed-in user is a staff member.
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
