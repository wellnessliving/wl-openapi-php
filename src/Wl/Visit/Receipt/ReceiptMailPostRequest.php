<?php

namespace WlSdk\Wl\Visit\Receipt;

class ReceiptMailPostRequest
{
    /**
     * Key of the business in which the visit is located.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the visit whose receipt is sent.
     *
     * @var string|null
     */
    public ?string $k_visit = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_visit' => $this->k_visit,
            ],
            static fn ($v) => $v !== null
        );
    }
}
