<?php

namespace WlSdk\Wl\Tax;

class TaxDeleteRequest
{
    /**
     * Key of the business of the tax to create, to change or to remove.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The tax key to get information for, to change or to remove.
     *
     * `''` or `'0'` in a `POST` request to create a new tax.
     *
     * @var string|null
     */
    public ?string $k_tax = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_tax' => $this->k_tax,
            ],
            static fn ($v) => $v !== null
        );
    }
}
