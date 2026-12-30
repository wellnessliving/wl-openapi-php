<?php

namespace WlSdk\Wl\Tax;

/**
 * Response from POST
 */
class TaxPostResponse
{
    /**
     * Key of the saved tax: the key of the new tax when a tax is created.
     *
     * @var string|null
     */
    public ?string $k_tax_save = null;

    public function __construct(array $data)
    {
        $this->k_tax_save = isset($data['k_tax_save']) ? (string)$data['k_tax_save'] : null;
    }
}
