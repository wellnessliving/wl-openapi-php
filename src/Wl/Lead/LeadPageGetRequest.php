<?php

namespace WlSdk\Wl\Lead;

class LeadPageGetRequest
{
    /**
     * Business key, taken by the GET from the URL.
     *
     * The POST takes the business from {@link \WlSdk\Wl\Lead\LeadPage} instead.
     *
     * @var string|null
     */
    public ?string $k_business_get = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business_get' => $this->k_business_get,
            ],
            static fn ($v) => $v !== null
        );
    }
}
