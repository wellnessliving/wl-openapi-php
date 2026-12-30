<?php

namespace WlSdk\Wl\Member\Progress\Config;

class ConfigGetRequest
{
    /**
     * Key of the business whose settings are read or saved.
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
