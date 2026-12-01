<?php

namespace WlSdk\Wl\Member\Progress\Field;

class FieldListGetRequest
{
    /**
     * The key of the business to list the measurements of.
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
