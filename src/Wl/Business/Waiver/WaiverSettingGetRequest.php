<?php

namespace WlSdk\Wl\Business\Waiver;

class WaiverSettingGetRequest
{
    /**
     * Key of the business.
     *
     *
     * A franchisee whose franchisor makes the clients sign one waiver across all the locations reads the waiver of
     * the
     * franchisor, and may not save its own.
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
